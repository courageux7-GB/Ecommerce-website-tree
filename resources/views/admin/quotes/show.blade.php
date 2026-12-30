@extends('layouts.admin')

@section('title', 'Orçamento ' . $quote->reference)
@section('heading', 'Orçamento ' . $quote->reference)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 max-w-5xl">
        <div class="lg:col-span-7 space-y-6">
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-2 text-sm">
                <h2 class="font-display font-black text-base mb-2">Dados do pedido</h2>
                <p><strong>Cliente:</strong> {{ $quote->customer_name }} @if($quote->company_name) ({{ $quote->company_name }}) @endif</p>
                <p><strong>E-mail:</strong> {{ $quote->email }} · <strong>Telefone:</strong> {{ $quote->phone ?: '—' }} · <strong>NIF:</strong> {{ $quote->nif ?: '—' }}</p>
                <p><strong>Destino:</strong> {{ $quote->delivery_postal_code }} {{ $quote->delivery_city }}</p>
                <div class="mt-3 p-3 bg-[#F5F5F5] border border-[#D4D4D4] rounded text-sm">
                    {{ $quote->message }}
                </div>
            </section>

            @if ($quote->items->isNotEmpty())
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
                    <h2 class="font-display font-black text-base mb-3">Artigos solicitados</h2>
                    @foreach ($quote->items as $item)
                        <div class="py-2 flex justify-between text-sm border-b border-[#E5E5E5] last:border-0">
                            <span>{{ $item->product_name }} ({{ $item->variant_label }}) — SKU {{ $item->sku }}</span>
                            <strong>× {{ $item->quantity }}</strong>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        <aside class="lg:col-span-5">
            <form action="{{ route('admin.quotes.update', $quote) }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-4">
                @csrf
                @method('PUT')
                <h2 class="font-display font-black text-base">Tratamento comercial</h2>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Estado</label>
                    <select name="status" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px] bg-white">
                        @foreach ($statuses as $st)
                            <option value="{{ $st->value }}" @selected($quote->status === $st)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Total proposto (€)</label>
                    <input type="number" step="0.01" name="quoted_total" value="{{ old('quoted_total', $quote->quoted_total) }}" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Notas internas</label>
                    <textarea name="admin_notes" rows="4" class="w-full p-3 text-sm border border-[#D4D4D4] rounded-[6px]">{{ old('admin_notes', $quote->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded-[6px] cursor-pointer">
                    Guardar orçamento
                </button>
            </form>
        </aside>
    </div>
@endsection
