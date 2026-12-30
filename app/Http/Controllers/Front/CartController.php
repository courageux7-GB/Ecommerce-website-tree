<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Cart\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(): View
    {
        $cart = $this->cartService->getCurrentCart(false);
        $summary = $this->cartService->summarize($cart);

        $inCartProductIds = $cart
            ? $cart->items->pluck('variant.product_id')->filter()->unique()->all()
            : [];

        $upsellProduct = Product::query()
            ->with(['activeVariants', 'primaryImage'])
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->when(! empty($inCartProductIds), fn ($q) => $q->whereNotIn('id', $inCartProductIds))
            ->first();

        return view('front.cart', compact('cart', 'summary', 'upsellProduct'));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $variant = ProductVariant::findOrFail($validated['variant_id']);

        try {
            $this->cartService->addItem($variant, (int) ($validated['quantity'] ?? 1));
        } catch (RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return redirect()->route('cart.index')->with('success', 'Produto adicionado ao carrinho.');
    }

    public function updateItem(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartService->getCurrentCart(false);
        abort_unless($cart && $cartItem->cart_id === $cart->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        try {
            $this->cartService->updateItemQuantity($cartItem, (int) $validated['quantity']);
        } catch (RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return redirect()->route('cart.index')->with('success', 'Carrinho atualizado.');
    }

    public function removeItem(CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartService->getCurrentCart(false);
        abort_unless($cart && $cartItem->cart_id === $cart->id, 403);

        $this->cartService->removeItem($cartItem);

        return redirect()->route('cart.index')->with('success', 'Artigo removido do carrinho.');
    }

    public function updateNote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->cartService->updateDeliveryNote($validated['delivery_note'] ?? null);

        return redirect()->route('cart.index')->with('success', 'Nota de entrega guardada.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:60'],
        ]);

        try {
            $this->cartService->applyCoupon($validated['code']);
        } catch (RuntimeException $e) {
            return back()->withErrors(['coupon' => $e->getMessage()]);
        }

        return redirect()->route('cart.index')->with('success', 'Cupão aplicado.');
    }
}
