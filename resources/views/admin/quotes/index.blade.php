@extends('layouts.admin')

@php use App\Support\Format; @endphp

@section('title', 'Orçamentos B2B')
@section('heading', 'Gestão de Orçamentos Profissionais')

@section('content')
    <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F3F3F3] border-b border-[#D4D4D4] text-xs uppercase text-left">
                <tr>
                    <th class="px-4 py-3">Referência</th>
                    <th class="px-4 py-3">Data</th>
                    <th class="px-4 py-3">Cliente / Empresa</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Valor proposto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E5]">
                @forelse ($quotes as $quote)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold">
                            <a href="{{ route('admin.quotes.show', $quote) }}" class="text-[#DC2626] hover:underline">{{ $quote->reference }}</a>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#525252]">{{ $quote->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold">{{ $quote->customer_name }}</span>
                            @if ($quote->company_name) <span class="text-xs text-[#525252]">({{ $quote->company_name }})</span> @endif
                            <span class="block text-xs text-[#525252]">{{ $quote->email }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 bg-[#F3F3F3] rounded text-xs font-semibold">{{ $quote->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-display font-bold">
                            {{ $quote->quoted_total ? Format::eur($quote->quoted_total) : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-[#525252]">Nenhum pedido de orçamento registado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $quotes->links() }}</div>
@endsection
