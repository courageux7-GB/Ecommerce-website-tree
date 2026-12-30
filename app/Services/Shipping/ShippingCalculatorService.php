<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Support\Collection;

class ShippingCalculatorService
{
    /**
     * Calculate eligible shipping options for a given destination and cart metrics.
     *
     * @return Collection<int, array{method_id: int, rate_id: int, name: string, carrier: ?string, estimated_delivery: ?string, price: float}>
     */
    public function calculateOptions(
        string $countryCode,
        ?string $district,
        ?string $postalCode,
        float $subtotal,
        float $totalWeightKg,
        int $totalPallets
    ): Collection {
        $zones = ShippingZone::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (ShippingZone $zone) => $this->matchesZone($zone, $countryCode, $district, $postalCode));

        if ($zones->isEmpty()) {
            return collect();
        }

        $rates = ShippingRate::query()
            ->with('method')
            ->whereIn('shipping_zone_id', $zones->pluck('id'))
            ->where('is_active', true)
            ->whereHas('method', fn ($q) => $q->where('is_active', true))
            ->get();

        return $rates
            ->filter(fn (ShippingRate $rate) => $this->matchesRange($rate, $totalWeightKg, $totalPallets))
            ->map(function (ShippingRate $rate) use ($subtotal, $totalPallets) {
                $price = (float) $rate->price;

                if ($rate->calculation_type === 'per_pallet') {
                    $price = round($price * max(1, $totalPallets), 2);
                }

                if ($rate->free_shipping_threshold !== null && $subtotal >= (float) $rate->free_shipping_threshold) {
                    $price = 0.00;
                }

                return [
                    'method_id' => $rate->shipping_method_id,
                    'rate_id' => $rate->id,
                    'name' => $rate->method->name,
                    'carrier' => $rate->method->carrier_name,
                    'estimated_delivery' => $rate->method->estimated_delivery_label,
                    'price' => $price,
                ];
            })
            ->unique('method_id')
            ->values();
    }

    public function defaultFlatShippingPrice(): float
    {
        $rate = ShippingRate::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        return $rate ? (float) $rate->price : 30.99;
    }

    private function matchesZone(ShippingZone $zone, string $countryCode, ?string $district, ?string $postalCode): bool
    {
        $countries = $zone->country_codes ?? [];
        if (! in_array(strtoupper($countryCode), $countries, true)) {
            return false;
        }

        $excluded = $zone->excluded_districts ?? [];
        if ($district && in_array($district, $excluded, true)) {
            return false;
        }

        $prefixes = $zone->postal_code_prefixes ?? [];
        if (! empty($prefixes) && $postalCode) {
            $normalized = preg_replace('/\D/', '', $postalCode);
            foreach ($prefixes as $prefix) {
                if (str_starts_with((string) $normalized, (string) $prefix)) {
                    return true;
                }
            }

            return false;
        }

        return true;
    }

    private function matchesRange(ShippingRate $rate, float $totalWeightKg, int $totalPallets): bool
    {
        $metric = match ($rate->calculation_type) {
            'by_weight' => $totalWeightKg,
            'per_pallet' => (float) $totalPallets,
            default => 0.0,
        };

        if ($metric < (float) $rate->min_value) {
            return false;
        }

        if ($rate->max_value !== null && $metric > (float) $rate->max_value) {
            return false;
        }

        return true;
    }
}
