<?php

namespace App\Services\Quote;

use App\Enums\QuoteStatus;
use App\Models\ProductVariant;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;

class QuoteService
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{variant_id: int, quantity: int}>  $items
     */
    public function createQuote(array $data, array $items = [], ?int $userId = null): Quote
    {
        return DB::transaction(function () use ($data, $items, $userId) {
            $quote = Quote::create([
                'reference' => $this->generateReference(),
                'user_id' => $userId,
                'customer_name' => $data['customer_name'],
                'company_name' => $data['company_name'] ?? null,
                'nif' => $data['nif'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'delivery_postal_code' => $data['delivery_postal_code'] ?? null,
                'delivery_city' => $data['delivery_city'] ?? null,
                'message' => $data['message'],
                'status' => QuoteStatus::New,
            ]);

            foreach ($items as $row) {
                if (empty($row['variant_id']) || empty($row['quantity'])) {
                    continue;
                }
                $variant = ProductVariant::with('product')->find($row['variant_id']);
                if (! $variant || ! $variant->product) {
                    continue;
                }
                $quote->items()->create([
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_label' => $variant->label,
                    'sku' => $variant->sku,
                    'quantity' => max(1, (int) $row['quantity']),
                    'requested_unit_price' => $variant->price,
                ]);
            }

            return $quote->load('items');
        });
    }

    private function generateReference(): string
    {
        $year = now()->format('Y');
        $sequence = Quote::count() + 1;

        return sprintf('ORC-%s-%05d', $year, $sequence);
    }
}
