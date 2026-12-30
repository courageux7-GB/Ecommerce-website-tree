@extends('layouts.admin')

@section('title', 'Envios & Tarifas')
@section('heading', 'Logística — Zonas & Tarifas de Envio')

@section('content')
    <div class="space-y-8 max-w-4xl">
        <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
            <h2 class="font-display font-black text-lg">Zonas de entrega</h2>
            @foreach ($zones as $zone)
                <form action="{{ route('admin.shipping.zones.update', $zone) }}" method="POST" class="p-4 bg-[#F5F5F5] border border-[#D4D4D4] rounded-[6px] space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Nome da zona</label>
                            <input type="text" name="name" value="{{ $zone->name }}" required class="w-full h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase mb-1">Regiões excluídas (separadas por vírgula, ex: Açores, Madeira)</label>
                            <input type="text" name="excluded_districts" value="{{ implode(', ', $zone->excluded_districts ?? []) }}" class="w-full h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded">
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold">
                            <input type="checkbox" name="is_active" value="1" @checked($zone->is_active)> Zona ativa
                        </label>
                        <button type="submit" class="px-4 py-1.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">Guardar zona</button>
                    </div>
                </form>
            @endforeach
        </section>

        <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
            <h2 class="font-display font-black text-lg">Tarifas de entrega (reflete-se também no fluxo Google Merchant)</h2>
            @foreach ($rates as $rate)
                <form action="{{ route('admin.shipping.rates.update', $rate) }}" method="POST" class="p-4 bg-[#F5F5F5] border border-[#D4D4D4] rounded-[6px] space-y-3">
                    @csrf
                    @method('PUT')
                    <p class="text-xs font-bold text-[#525252]">{{ $rate->zone->name }} — {{ $rate->method->name }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Tipo de cálculo</label>
                            <select name="calculation_type" class="w-full h-9 px-2 text-sm bg-white border border-[#D4D4D4] rounded">
                                <option value="flat" @selected($rate->calculation_type === 'flat')>Taxa fixa por encomenda</option>
                                <option value="per_pallet" @selected($rate->calculation_type === 'per_pallet')>Por palete</option>
                                <option value="by_weight" @selected($rate->calculation_type === 'by_weight')>Por peso (kg)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Preço (€)</label>
                            <input type="number" step="0.01" name="price" value="{{ $rate->price }}" required class="w-full h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1">Grátis a partir de (€)</label>
                            <input type="number" step="0.01" name="free_shipping_threshold" value="{{ $rate->free_shipping_threshold }}" placeholder="Opcional" class="w-full h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full h-9 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">Atualizar tarifa</button>
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input type="checkbox" name="is_active" value="1" @checked($rate->is_active)> Tarifa ativa
                    </label>
                </form>
            @endforeach
        </section>
    </div>
@endsection
