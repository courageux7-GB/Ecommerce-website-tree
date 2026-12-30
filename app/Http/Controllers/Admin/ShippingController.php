<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingController extends Controller
{
    public function index(): View
    {
        $zones = ShippingZone::with('rates.method')->orderBy('sort_order')->get();
        $methods = ShippingMethod::orderBy('sort_order')->get();
        $rates = ShippingRate::with(['zone', 'method'])->orderBy('id')->get();

        return view('admin.shipping.index', compact('zones', 'methods', 'rates'));
    }

    public function updateRate(Request $request, ShippingRate $rate): RedirectResponse
    {
        $validated = $request->validate([
            'calculation_type' => ['required', 'in:flat,per_pallet,by_weight'],
            'price' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $rate->update([
            'calculation_type' => $validated['calculation_type'],
            'price' => $validated['price'],
            'free_shipping_threshold' => ($validated['free_shipping_threshold'] ?? null) !== null && $validated['free_shipping_threshold'] !== '' ? $validated['free_shipping_threshold'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Tarifa de envio atualizada com sucesso.');
    }

    public function updateZone(Request $request, ShippingZone $zone): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'excluded_districts' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $excluded = array_values(array_filter(array_map('trim', explode(',', (string) ($validated['excluded_districts'] ?? '')))));

        $zone->update([
            'name' => $validated['name'],
            'excluded_districts' => $excluded,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Zona de entrega atualizada.');
    }
}
