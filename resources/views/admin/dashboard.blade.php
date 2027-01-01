@extends('layouts.admin')

@php use App\Support\Format; @endphp

@section('title', 'Painel')
@section('heading', 'Painel de Administração')

@section('content')
    {{-- KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
            <p class="text-xs font-bold uppercase text-[#525252]">Faturação confirmada</p>
            <p class="font-display font-black text-3xl text-[#0A0A0A] mt-1">{{ Format::eur($stats['revenue_paid']) }}</p>
            <p class="text-xs text-[#525252] mt-1">Pendente: {{ Format::eur($stats['revenue_pending']) }}</p>
        </div>
        <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
            <p class="text-xs font-bold uppercase text-[#525252]">Encomendas</p>
            <p class="font-display font-black text-3xl text-[#0A0A0A] mt-1">{{ $stats['orders_total'] }}</p>
            <p class="text-xs text-[#DC2626] font-semibold mt-1">{{ $stats['orders_pending_payment'] }} a aguardar transferência</p>
        </div>
        <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
            <p class="text-xs font-bold uppercase text-[#525252]">Orçamentos B2B abertos</p>
            <p class="font-display font-black text-3xl text-[#0A0A0A] mt-1">{{ $stats['quotes_open'] }}</p>
            <p class="text-xs text-[#525252] mt-1">Novos ou em análise</p>
        </div>
        <div class="bg-[#0A0A0A] text-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
            <p class="text-xs font-bold uppercase text-[#DC2626]">Google Merchant Center</p>
            <p class="font-display font-black text-3xl text-white mt-1">{{ $stats['variants_feed_ready'] }}</p>
            <a href="{{ route('feeds.google-merchant') }}" target="_blank" class="inline-block text-xs text-[#E5E5E5] hover:text-[#DC2626] font-extrabold underline mt-1">
                SKUs ativos no fluxo XML
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Orders --}}
        <section class="lg:col-span-8 bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-black text-lg text-[#0A0A0A]">Últimas encomendas</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#DC2626] hover:underline">Ver todas</a>
            </div>
            @if ($recentOrders->isEmpty())
                <p class="text-sm text-[#525252]">Ainda não existem encomendas registadas.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-[#E5E5E5] text-xs uppercase text-[#525252] text-left">
                            <tr>
                                <th class="py-2">Referência</th>
                                <th class="py-2">Cliente</th>
                                <th class="py-2">Estado</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E5E5]">
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="py-2.5 font-mono font-bold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-[#DC2626] hover:underline">{{ $order->reference }}</a>
                                    </td>
                                    <td class="py-2.5">{{ $order->customer_name }}</td>
                                    <td class="py-2.5">
                                        <span class="px-2 py-0.5 bg-[#F3F3F3] rounded text-xs font-semibold">{{ $order->status->label() }}</span>
                                    </td>
                                    <td class="py-2.5 text-right font-display font-bold">{{ Format::eur($order->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Alerts & Quotes --}}
        <aside class="lg:col-span-4 space-y-6">
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
                <h2 class="font-display font-black text-base text-[#0A0A0A] mb-3">Alertas de stock ({{ $stats['low_stock_count'] }})</h2>
                @if ($lowStockVariants->isEmpty())
                    <p class="text-xs text-emerald-700 font-semibold">Todos os artigos têm stock suficiente.</p>
                @else
                    <ul class="space-y-2 text-xs">
                        @foreach ($lowStockVariants as $v)
                            <li class="flex justify-between items-center">
                                <a href="{{ route('admin.products.edit', $v->product_id) }}" class="font-medium hover:text-[#DC2626] truncate pr-2">
                                    {{ $v->sku }} — {{ $v->product?->name }}
                                </a>
                                <span class="px-2 py-0.5 bg-red-100 text-red-800 font-bold rounded shrink-0">{{ $v->stock_quantity }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-display font-black text-base text-[#0A0A0A]">Últimos orçamentos</h2>
                    <a href="{{ route('admin.quotes.index') }}" class="text-xs font-bold text-[#DC2626] hover:underline">Ver todos</a>
                </div>
                @if ($recentQuotes->isEmpty())
                    <p class="text-xs text-[#525252]">Nenhum pedido de orçamento.</p>
                @else
                    <ul class="space-y-2.5 text-xs">
                        @foreach ($recentQuotes as $q)
                            <li class="flex justify-between items-center">
                                <a href="{{ route('admin.quotes.show', $q) }}" class="font-semibold hover:text-[#DC2626]">
                                    {{ $q->reference }} · {{ $q->customer_name }}
                                </a>
                                <span class="px-2 py-0.5 bg-[#F3F3F3] rounded font-bold">{{ $q->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </div>
@endsection
