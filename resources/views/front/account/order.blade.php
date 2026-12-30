@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', 'Encomenda ' . $order->reference . ' — Mário & Félix')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 space-y-6">
        <a href="{{ route('account.index') }}" class="text-xs font-bold text-[#DC2626] hover:underline">&larr; Voltar à minha conta</a>

        <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E5E5E5]">
                <div>
                    <h1 class="font-display font-black text-2xl text-[#0A0A0A]">Encomenda {{ $order->reference }}</h1>
                    <p class="text-xs text-[#525252]">Registada em {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="px-3 py-1 bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[4px]">
                    {{ $order->status->label() }}
                </span>
            </div>

            <div class="divide-y divide-[#E5E5E5]">
                @foreach ($order->items as $item)
                    <div class="py-3 flex justify-between text-sm">
                        <div>
                            <p class="font-semibold text-[#0A0A0A]">{{ $item->product_name }}</p>
                            <p class="text-xs text-[#525252]">{{ $item->variant_label }} · SKU {{ $item->sku }} × {{ $item->quantity }}</p>
                        </div>
                        <span class="font-display font-bold">{{ Format::eur($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t-2 border-[#0A0A0A] pt-3 space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ Format::eur($order->subtotal) }}</span></div>
                <div class="flex justify-between"><span>Envio</span><span>{{ Format::eur($order->shipping_amount) }}</span></div>
                <div class="flex justify-between font-display font-black text-lg pt-1"><span>Total</span><span>{{ Format::eur($order->total) }}</span></div>
            </div>
        </div>
    </div>
@endsection
