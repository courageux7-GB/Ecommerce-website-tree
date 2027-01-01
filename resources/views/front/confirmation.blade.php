@extends('layouts.front')

@php
    use App\Support\Format;
    $instructions = $payment?->instructions_payload ?? [];
@endphp

@section('title', 'Encomenda confirmada ' . $order->reference . ' — Mário & Félix')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 space-y-8">
        <div class="bg-[#0A0A0A] text-white rounded-[10px] p-8">
            <span class="inline-block bg-[#DC2626] text-white font-display font-black text-xs uppercase px-3 py-1 rounded-[4px] mb-3">
                {{ $order->status->label() }}
            </span>
            <h1 class="font-display font-black text-3xl text-white">Obrigado pela sua encomenda!</h1>
            <p class="text-sm text-[#A3A3A3] mt-2">
                Referência: <strong class="text-[#DC2626] font-mono">{{ $order->reference }}</strong> · E-mail: {{ $order->customer_email }}
            </p>
        </div>

        {{-- Bank Transfer Instructions (only shown once admin verifies and approves sending) --}}
        @if (! empty($instructions['bank_details_sent']) && ! empty($instructions['iban']))
            <section class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[6px] p-6 sm:p-8 text-[#0A0A0A] space-y-4">
                <h2 class="font-display font-black text-xl uppercase">Instruções de Transferência Bancária</h2>
                <p class="text-sm leading-relaxed">
                    {{ $instructions['note'] ?? 'Efetue a transferência bancária indicando a referência da sua encomenda. A encomenda será processada após receção do pagamento.' }}
                </p>
                <div class="bg-white border-2 border-[#0A0A0A] rounded-[6px] p-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="sm:col-span-2">
                        <p class="text-xs uppercase font-bold text-[#525252]">IBAN</p>
                        <p class="font-mono font-bold text-base text-[#0A0A0A]">{{ $instructions['iban'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-bold text-[#525252]">Titular</p>
                        <p class="font-bold text-[#0A0A0A]">{{ $instructions['beneficiary'] ?? 'Mário & Félix – Comércio de Madeiras, Lda.' }}</p>
                    </div>
                    @if (! empty($instructions['bic']))
                        <div>
                            <p class="text-xs uppercase font-bold text-[#525252]">BIC</p>
                            <p class="font-mono font-bold text-[#0A0A0A]">{{ $instructions['bic'] }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs uppercase font-bold text-[#525252]">Motivo</p>
                        <p class="font-mono font-black text-[#DC2626]">{{ $instructions['motif'] ?? $order->reference }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-bold text-[#525252]">Montante a transferir</p>
                        <p class="font-display font-black text-lg text-[#0A0A0A]">{{ Format::eur($order->total) }}</p>
                    </div>
                </div>
                <div class="p-3.5 bg-white border-l-4 border-[#DC2626] rounded-[4px] text-xs sm:text-sm leading-relaxed text-[#0A0A0A]">
                    <strong>NB:</strong> Após efetuar a transferência bancária, por favor envie o <strong>comprovativo de pagamento</strong> por e-mail para <a href="mailto:infomariofelix@gmail.com" class="text-[#DC2626] font-bold underline">infomariofelix@gmail.com</a>, indicando o motivo <strong>{{ $instructions['motif'] ?? $order->reference }}</strong>, para agilizarmos a validação e o envio.
                </div>
            </section>
        @else
            <section class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[6px] p-6 sm:p-8 text-[#0A0A0A] space-y-3">
                <h2 class="font-display font-black text-xl uppercase">Instruções de Transferência Bancária — Em verificação</h2>
                <p class="text-sm leading-relaxed">
                    A sua encomenda <strong>{{ $order->reference }}</strong> foi registada com sucesso. A nossa equipa está a verificar a disponibilidade e a logística da entrega. Assim que a verificação estiver concluída, receberá por e-mail em <strong>{{ $order->customer_email }}</strong> os dados bancários (<strong>IBAN / BIC</strong>) para efetuar a transferência.
                </p>
            </section>
        @endif

        {{-- Order Snapshot --}}
        <section class="bg-white border-2 border-[#0A0A0A] rounded-[10px] p-6 space-y-4">
            <h2 class="font-display font-black text-lg text-[#0A0A0A]">Artigos da encomenda</h2>
            <div class="divide-y divide-[#E5E5E5]">
                @foreach ($order->items as $item)
                    <div class="py-3 flex justify-between text-sm">
                        <div>
                            <p class="font-semibold text-[#0A0A0A]">{{ $item->product_name }}</p>
                            <p class="text-xs text-[#525252]">{{ $item->variant_label }} · SKU {{ $item->sku }} · Qtd: {{ $item->quantity }}</p>
                        </div>
                        <span class="font-display font-bold text-[#0A0A0A]">{{ Format::eur($item->line_total) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t-2 border-[#0A0A0A] pt-3 space-y-1 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ Format::eur($order->subtotal) }}</span></div>
                <div class="flex justify-between"><span>Envio ({{ $order->shipping_method_name }})</span><span>{{ Format::eur($order->shipping_amount) }}</span></div>
                <div class="flex justify-between font-display font-black text-lg pt-1"><span>Total</span><span>{{ Format::eur($order->total) }}</span></div>
            </div>
        </section>

        <div class="flex gap-4">
            <a href="{{ route('home') }}" class="px-6 py-3 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-sm uppercase rounded-[6px] transition">
                Voltar à loja
            </a>
            @auth
                <a href="{{ route('account.index') }}" class="px-6 py-3 border-2 border-[#0A0A0A] font-display font-extrabold text-sm uppercase rounded-[6px] hover:bg-[#F3F3F3] transition">
                    Ver as minhas encomendas
                </a>
            @endauth
        </div>
    </div>
@endsection
