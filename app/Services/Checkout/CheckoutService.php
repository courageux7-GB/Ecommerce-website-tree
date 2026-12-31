<?php

namespace App\Services\Checkout;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\OrderReceivedMail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Setting;
use App\Services\Cart\CartService;
use App\Services\Payment\PaymentService;
use App\Services\Shipping\ShippingCalculatorService;
use App\Services\Stock\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly StockService $stockService,
        private readonly ShippingCalculatorService $shippingCalculator,
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Atomically place an order from the active cart with full historical snapshots.
     *
     * @param  array<string, mixed>  $data
     */
    public function placeOrder(Cart $cart, array $data, ?int $userId = null): Order
    {
        $cart->load(['items.variant.product', 'coupon']);

        if ($cart->items->isEmpty()) {
            throw new RuntimeException('O seu carrinho está vazio.');
        }

        return DB::transaction(function () use ($cart, $data, $userId) {
            $preliminary = $this->cartService->summarize($cart, 0.0);

            $shippingOptions = $this->shippingCalculator->calculateOptions(
                countryCode: $data['shipping_country_code'] ?? 'PT',
                district: $data['shipping_district'] ?? null,
                postalCode: $data['shipping_postal_code'] ?? null,
                subtotal: $preliminary['subtotal'],
                totalWeightKg: $preliminary['total_weight_kg'],
                totalPallets: $preliminary['total_pallets'],
            );

            $selectedShipping = $shippingOptions->first();
            if (! $selectedShipping) {
                throw new RuntimeException('Não existe método de entrega disponível para o destino selecionado.');
            }

            $totals = $this->cartService->summarize($cart, $selectedShipping['price']);

            $order = Order::create([
                'reference' => $this->generateReference(),
                'access_token' => Str::random(48),
                'user_id' => $userId,
                'customer_email' => $data['email'],
                'customer_name' => trim($data['shipping_first_name'].' '.$data['shipping_last_name']),
                'customer_phone' => $data['shipping_phone'] ?? null,
                'status' => OrderStatus::PendingPayment,
                'payment_status' => PaymentStatus::Pending,
                'shipping_method_name' => $selectedShipping['name'],
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount'],
                'shipping_amount' => $totals['shipping'],
                'tax_rate' => $totals['tax_rate'],
                'tax_amount' => $totals['tax_amount'],
                'total' => $totals['total'],
                'total_weight_kg' => $totals['total_weight_kg'],
                'currency' => 'EUR',
                'coupon_code' => $cart->coupon?->code,
                'delivery_note' => $data['delivery_note'] ?? $cart->delivery_note,
                'placed_at' => now(),
            ]);

            foreach ($cart->items as $item) {
                $variant = $item->variant;
                $this->stockService->debitForOrder($variant, $item->quantity, $order, $userId);

                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_label' => $variant->label,
                    'sku' => $variant->sku,
                    'packaging' => $variant->packaging,
                    'unit_price' => $variant->price,
                    'weight_kg' => $variant->weight_kg,
                    'quantity' => $item->quantity,
                    'line_total' => round((float) $variant->price * $item->quantity, 2),
                ]);
            }

            $shippingAddress = [
                'type' => 'shipping',
                'first_name' => $data['shipping_first_name'],
                'last_name' => $data['shipping_last_name'],
                'company' => $data['shipping_company'] ?? null,
                'address_line_1' => $data['shipping_address_line_1'],
                'address_line_2' => $data['shipping_address_line_2'] ?? null,
                'postal_code' => $data['shipping_postal_code'],
                'city' => $data['shipping_city'],
                'district' => $data['shipping_district'] ?? null,
                'country_code' => $data['shipping_country_code'] ?? 'PT',
                'phone' => $data['shipping_phone'] ?? null,
            ];
            $order->addresses()->create($shippingAddress);

            $useDifferentBilling = ! empty($data['different_billing_address']);
            $billingAddress = $useDifferentBilling ? [
                'type' => 'billing',
                'first_name' => $data['billing_first_name'],
                'last_name' => $data['billing_last_name'],
                'company' => $data['billing_company'] ?? null,
                'address_line_1' => $data['billing_address_line_1'],
                'address_line_2' => $data['billing_address_line_2'] ?? null,
                'postal_code' => $data['billing_postal_code'],
                'city' => $data['billing_city'],
                'district' => $data['billing_district'] ?? null,
                'country_code' => $data['billing_country_code'] ?? 'PT',
                'phone' => $data['billing_phone'] ?? null,
            ] : array_merge($shippingAddress, ['type' => 'billing']);

            $order->addresses()->create($billingAddress);

            $order->statusHistories()->create([
                'from_status' => null,
                'to_status' => OrderStatus::PendingPayment->value,
                'user_id' => $userId,
                'comment' => 'Encomenda criada — a aguardar transferência bancária.',
            ]);

            if ($cart->coupon) {
                $cart->coupon->increment('uses_count');
            }

            $this->paymentService->initializePayment($order, $data['payment_method'] ?? 'bank_transfer');
            $this->cartService->clearCart($cart);

            DB::afterCommit(function () use ($order) {
                try {
                    Mail::to($order->customer_email)->send(new OrderReceivedMail($order));
                } catch (Throwable $e) {
                    Log::error('Failed sending order received email to customer', ['order' => $order->reference, 'error' => $e->getMessage()]);
                }

                $adminEmail = Setting::getValue('company_email', config('mail.from.address', 'infomariofelix@gmail.com'));
                try {
                    Mail::raw(
                        "Nova encomenda recebida na loja Mário & Félix!\n\n"
                        ."Referência: {$order->reference}\n"
                        ."Cliente: {$order->customer_name} ({$order->customer_email})\n"
                        ."Total: €".number_format((float) $order->total, 2, ',', '.')."\n\n"
                        ."Aceda ao back-office para verificar a encomenda e enviar o IBAN/BIC ao cliente:\n"
                        .route('admin.orders.show', $order),
                        fn ($m) => $m->to($adminEmail)->subject("Nova encomenda {$order->reference} — Mário & Félix")
                    );
                } catch (Throwable $e) {
                    Log::error('Failed sending new order alert email', ['order' => $order->reference, 'error' => $e->getMessage()]);
                }
            });

            return $order->load(['items', 'addresses', 'payments']);
        });
    }

    private function generateReference(): string
    {
        $year = now()->format('Y');
        $sequence = Order::withTrashed()->count() + 1;

        return sprintf('LL-%s-%05d', $year, $sequence);
    }
}
