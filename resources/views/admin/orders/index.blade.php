@extends('layouts.admin')

@php use App\Support\Format; @endphp

@section('title', 'Encomendas')
@section('heading', 'Gestão de Encomendas & Pagamentos')

@section('content')
    <form method="GET" class="flex flex-wrap items-center gap-2 mb-6">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Referência, cliente ou e-mail..." class="h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
        <select name="status" class="h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
            <option value="">Todos os estados</option>
            @foreach ($statuses as $st)
                <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 px-4 bg-[#0A0A0A] text-white font-bold text-xs uppercase rounded-[6px] cursor-pointer">Filtrar</button>
    </form>

    <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F3F3F3] border-b border-[#D4D4D4] text-xs uppercase text-left">
                <tr>
                    <th class="px-4 py-3">Referência</th>
                    <th class="px-4 py-3">Data</th>
                    <th class="px-4 py-3">Cliente</th>
                    <th class="px-4 py-3">Pagamento</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E5]">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-[#DC2626] hover:underline">{{ $order->reference }}</a>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#525252]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold">{{ $order->customer_name }}</span>
                            <span class="block text-xs text-[#525252]">{{ $order->customer_email }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs font-bold">
                            <span>{{ $order->payment_status->label() }}</span>
                            @if ($order->payment_status->value === 'pending')
                                @php $sent = ! empty($order->payments->first()?->instructions_payload['bank_details_sent']); @endphp
                                <span class="block mt-0.5 text-[11px] font-bold {{ $sent ? 'text-emerald-700' : 'text-[#DC2626]' }}">
                                    {{ $sent ? 'IBAN enviado' : 'Enviar IBAN' }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 bg-[#F3F3F3] rounded text-xs font-semibold">{{ $order->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-display font-black">{{ Format::eur($order->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-[#525252]">Nenhuma encomenda encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
