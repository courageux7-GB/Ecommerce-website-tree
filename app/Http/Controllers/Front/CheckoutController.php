<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use App\Services\Shipping\ShippingCalculatorService;
use App\Support\Portugal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
        private readonly ShippingCalculatorService $shippingCalculator,
    ) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->getCurrentCart(false);

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'O seu carrinho está vazio.']);
        }

        $summary = $this->cartService->summarize($cart);
        $districts = Portugal::districts();
        $shippingOptions = $this->shippingCalculator->calculateOptions(
            countryCode: 'PT',
            district: null,
            postalCode: null,
            subtotal: $summary['subtotal'],
            totalWeightKg: $summary['total_weight_kg'],
            totalPallets: $summary['total_pallets'],
        );

        $defaultAddress = Auth::user()?->addresses()->where('type', 'shipping')->where('is_default', true)->first();

        return view('front.checkout', compact('cart', 'summary', 'districts', 'shippingOptions', 'defaultAddress'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $this->cartService->getCurrentCart(false);

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'O seu carrinho está vazio.']);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'shipping_first_name' => ['required', 'string', 'max:100'],
            'shipping_last_name' => ['required', 'string', 'max:100'],
            'shipping_company' => ['nullable', 'string', 'max:150'],
            'shipping_address_line_1' => ['required', 'string', 'max:255'],
            'shipping_address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:20', 'regex:/^\d{4}-?\d{3}$/'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_district' => ['required', 'string', 'max:100'],
            'shipping_country_code' => ['nullable', 'string', 'size:2'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'delivery_note' => ['nullable', 'string', 'max:500'],
            'different_billing_address' => ['nullable', 'boolean'],
            'billing_first_name' => ['required_if:different_billing_address,1', 'nullable', 'string', 'max:100'],
            'billing_last_name' => ['required_if:different_billing_address,1', 'nullable', 'string', 'max:100'],
            'billing_company' => ['nullable', 'string', 'max:150'],
            'billing_address_line_1' => ['required_if:different_billing_address,1', 'nullable', 'string', 'max:255'],
            'billing_address_line_2' => ['nullable', 'string', 'max:255'],
            'billing_postal_code' => ['required_if:different_billing_address,1', 'nullable', 'string', 'max:20'],
            'billing_city' => ['required_if:different_billing_address,1', 'nullable', 'string', 'max:120'],
            'billing_district' => ['nullable', 'string', 'max:100'],
            'billing_country_code' => ['nullable', 'string', 'size:2'],
            'billing_phone' => ['nullable', 'string', 'max:30'],
            'payment_method' => ['required', 'in:bank_transfer'],
        ], [
            'shipping_postal_code.regex' => 'Indique um código postal português válido (ex.: 3400-431).',
        ]);

        try {
            $order = $this->checkoutService->placeOrder($cart, $validated, Auth::id());
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['checkout' => $e->getMessage()]);
        }

        return redirect()->route('checkout.confirmation', [
            'reference' => $order->reference,
            'token' => $order->access_token,
        ]);
    }

    public function confirmation(string $reference, string $token): View
    {
        $order = Order::query()
            ->with(['items', 'addresses', 'payments'])
            ->where('reference', $reference)
            ->where('access_token', $token)
            ->firstOrFail();

        $payment = $order->payments->first();

        return view('front.confirmation', compact('order', 'payment'));
    }
}
