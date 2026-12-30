<?php

namespace App\Services\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\Shipping\ShippingCalculatorService;
use App\Services\Stock\StockService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use RuntimeException;

class CartService
{
    private const SESSION_KEY = 'lobolenha_cart_token';

    public function __construct(
        private readonly StockService $stockService,
        private readonly ShippingCalculatorService $shippingCalculator,
    ) {}

    public function getCurrentCart(bool $createIfMissing = true): ?Cart
    {
        if (Auth::check()) {
            $cart = Cart::query()->where('user_id', Auth::id())->first();
            if (! $cart && $createIfMissing) {
                $cart = Cart::create(['user_id' => Auth::id()]);
            }

            return $cart?->load(['items.variant.product.primaryImage', 'coupon']);
        }

        $token = Session::get(self::SESSION_KEY);
        if (! $token) {
            if (! $createIfMissing) {
                return null;
            }
            $token = Str::random(40);
            Session::put(self::SESSION_KEY, $token);
        }

        $cart = Cart::query()->where('session_token', $token)->first();
        if (! $cart && $createIfMissing) {
            $cart = Cart::create(['session_token' => $token]);
        }

        return $cart?->load(['items.variant.product.primaryImage', 'coupon']);
    }

    public function mergeGuestCartIntoUser(int $userId): void
    {
        $token = Session::get(self::SESSION_KEY);
        if (! $token) {
            return;
        }

        $guestCart = Cart::query()->with('items')->where('session_token', $token)->first();
        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($guestCart->items as $item) {
            $existing = $userCart->items()->where('product_variant_id', $item->product_variant_id)->first();
            if ($existing) {
                $existing->increment('quantity', $item->quantity);
            } else {
                $userCart->items()->create([
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                ]);
            }
        }

        if ($guestCart->delivery_note && ! $userCart->delivery_note) {
            $userCart->update(['delivery_note' => $guestCart->delivery_note]);
        }

        $guestCart->delete();
        Session::forget(self::SESSION_KEY);
    }

    public function addItem(ProductVariant $variant, int $quantity = 1): CartItem
    {
        $quantity = max(1, $quantity);
        $cart = $this->getCurrentCart(true);

        $existing = $cart->items()->where('product_variant_id', $variant->id)->first();
        $targetQty = ($existing?->quantity ?? 0) + $quantity;

        if (! $this->stockService->checkAvailability($variant, $targetQty)) {
            throw new RuntimeException("Stock insuficiente. Disponível: {$variant->stock_quantity} unidade(s).");
        }

        if ($existing) {
            $existing->update(['quantity' => $targetQty]);

            return $existing;
        }

        return $cart->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
        ]);
    }

    public function updateItemQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        if (! $this->stockService->checkAvailability($item->variant, $quantity)) {
            throw new RuntimeException("Stock insuficiente. Disponível: {$item->variant->stock_quantity} unidade(s).");
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function updateDeliveryNote(?string $note): void
    {
        $cart = $this->getCurrentCart(false);
        if ($cart) {
            $cart->update(['delivery_note' => $note]);
        }
    }

    public function applyCoupon(string $code): Coupon
    {
        $cart = $this->getCurrentCart(true);
        $coupon = Coupon::query()
            ->where('code', strtoupper(trim($code)))
            ->where('is_active', true)
            ->first();

        if (! $coupon) {
            throw new RuntimeException('Código promocional inválido.');
        }

        $now = now();
        if (($coupon->starts_at && $now->lt($coupon->starts_at)) || ($coupon->ends_at && $now->gt($coupon->ends_at))) {
            throw new RuntimeException('Este código promocional expirou.');
        }

        if ($coupon->max_uses !== null && $coupon->uses_count >= $coupon->max_uses) {
            throw new RuntimeException('Limite de utilizações deste cupão atingido.');
        }

        $cart->update(['coupon_id' => $coupon->id]);

        return $coupon;
    }

    public function clearCart(Cart $cart): void
    {
        $cart->items()->delete();
        $cart->update(['coupon_id' => null, 'delivery_note' => null]);
    }

    /**
     * Server-side recalculation of cart totals (prices include Portuguese IVA by default).
     *
     * @return array{item_count: int, subtotal: float, discount: float, shipping: float, tax_rate: float, tax_amount: float, total: float, total_weight_kg: float, total_pallets: int}
     */
    public function summarize(?Cart $cart, ?float $overrideShipping = null): array
    {
        if (! $cart || $cart->items->isEmpty()) {
            return [
                'item_count' => 0,
                'subtotal' => 0.0,
                'discount' => 0.0,
                'shipping' => 0.0,
                'tax_rate' => (float) Setting::getValue('default_tax_rate', 23.0),
                'tax_amount' => 0.0,
                'total' => 0.0,
                'total_weight_kg' => 0.0,
                'total_pallets' => 0,
            ];
        }

        $subtotal = 0.0;
        $totalWeight = 0.0;
        $totalPallets = 0;
        $itemCount = 0;

        foreach ($cart->items as $item) {
            if (! $item->variant) {
                continue;
            }
            $subtotal += (float) $item->variant->price * $item->quantity;
            $totalWeight += (float) $item->variant->weight_kg * $item->quantity;
            $totalPallets += (int) $item->variant->pallet_count * $item->quantity;
            $itemCount += $item->quantity;
        }

        $subtotal = round($subtotal, 2);

        $discount = 0.0;
        if ($cart->coupon && $cart->coupon->is_active) {
            if ($cart->coupon->min_order_amount === null || $subtotal >= (float) $cart->coupon->min_order_amount) {
                $discount = $cart->coupon->discount_type === 'percentage'
                    ? round($subtotal * ((float) $cart->coupon->discount_value / 100), 2)
                    : min($subtotal, (float) $cart->coupon->discount_value);
            }
        }

        $shipping = $overrideShipping ?? $this->shippingCalculator->defaultFlatShippingPrice();
        $total = round(max(0, $subtotal - $discount + $shipping), 2);

        $taxRate = (float) Setting::getValue('default_tax_rate', 23.0);
        // Prices include IVA: tax_amount = total - (total / (1 + rate/100))
        $taxAmount = $taxRate > 0
            ? round($total - ($total / (1 + ($taxRate / 100))), 2)
            : 0.0;

        return [
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => round($shipping, 2),
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'total_weight_kg' => round($totalWeight, 3),
            'total_pallets' => $totalPallets,
        ];
    }
}
