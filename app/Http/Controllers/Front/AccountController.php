<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Support\Portugal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $orders = $user->orders()->with('items')->latest()->take(10)->get();
        $quotes = $user->quotes()->with('items')->latest()->take(10)->get();
        $addresses = $user->addresses()->latest()->get();
        $districts = Portugal::districts();

        return view('front.account.index', compact('user', 'orders', 'quotes', 'addresses', 'districts'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Perfil atualizado com sucesso.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:shipping,billing'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        if (! empty($validated['is_default'])) {
            $user->addresses()->where('type', $validated['type'])->update(['is_default' => false]);
        }

        $user->addresses()->create(array_merge($validated, [
            'country_code' => 'PT',
            'is_default' => (bool) ($validated['is_default'] ?? false),
        ]));

        return back()->with('success', 'Morada guardada com sucesso.');
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);
        $address->delete();

        return back()->with('success', 'Morada removida.');
    }

    public function showOrder(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);
        $order->load(['items', 'addresses', 'payments', 'shipments.histories', 'statusHistories']);

        return view('front.account.order', compact('order'));
    }
}
