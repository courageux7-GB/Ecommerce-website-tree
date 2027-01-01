@extends('layouts.admin')

@php use App\Support\Format; @endphp

@section('title', 'Encomenda ' . $order->reference)
@section('heading', 'Encomenda ' . $order->reference)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            {{-- Items Snapshot --}}
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5">
                <h2 class="font-display font-black text-base mb-4">Artigos (snapshot histórico)</h2>
                <div class="divide-y divide-[#E5E5E5]">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex justify-between text-sm">
                            <div>
                                <p class="font-semibold">{{ $item->product_name }}</p>
                                <p class="text-xs text-[#525252]">{{ $item->variant_label }} · SKU {{ $item->sku }} · Qtd: {{ $item->quantity }} × {{ Format::eur($item->unit_price) }}</p>
                            </div>
                            <span class="font-display font-bold">{{ Format::eur($item->line_total) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="border-t-2 border-[#0A0A0A] mt-3 pt-3 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>{{ Format::eur($order->subtotal) }}</span></div>
                    <div class="flex justify-between"><span>Envio ({{ $order->shipping_method_name }})</span><span>{{ Format::eur($order->shipping_amount) }}</span></div>
                    <div class="flex justify-between font-display font-black text-lg"><span>Total (IVA incluído)</span><span>{{ Format::eur($order->total) }}</span></div>
                </div>
            </section>

            {{-- Bank Transfer Payment Confirmation --}}
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-4">
                <h2 class="font-display font-black text-base">Pagamentos (Transferência Bancária)</h2>
                @foreach ($order->payments as $payment)
                    @php
                        $payload = $payment->instructions_payload ?? [];
                        $ibanSent = ! empty($payload['bank_details_sent']);
                        $verifiedAtFormatted = ! empty($payload['verified_at'])
                            ? \Illuminate\Support\Carbon::parse($payload['verified_at'])->timezone(config('app.timezone'))->format('d/m/Y H:i')
                            : null;
                    @endphp
                    <div class="p-4 bg-[#F5F5F5] border border-[#D4D4D4] rounded-[6px] space-y-4" x-data="{ editIban: {{ ($ibanSent && ! $errors->any()) ? 'false' : 'true' }} }">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="text-sm">
                                <p class="font-bold">{{ $payment->method_label }} — {{ Format::eur($payment->amount) }}</p>
                                <p class="text-xs text-[#525252]">
                                    Estado: <strong>{{ $payment->status->label() }}</strong>
                                    @if ($payment->status->value === 'paid' && $payment->paid_at)
                                        · <span class="text-emerald-700 font-bold">Pago em {{ $payment->paid_at->format('d/m/Y H:i') }}</span>
                                    @elseif ($ibanSent)
                                        · <span class="text-emerald-700 font-bold">IBAN enviado — A aguardar receção da transferência</span>
                                    @else
                                        · <span class="text-[#DC2626] font-bold">Passo 1: A aguardar verificação e envio do IBAN</span>
                                    @endif
                                </p>
                            </div>
                            @if ($payment->status->value === 'pending')
                                @can('payments.confirm')
                                    <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <input type="text" name="transaction_id" placeholder="Ref. bancária (opcional)" class="h-9 px-2.5 text-xs bg-white border border-[#D4D4D4] rounded">
                                        <button type="submit" class="h-9 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs uppercase rounded cursor-pointer">
                                            Confirmar receção
                                        </button>
                                    </form>
                                @endcan
                            @endif
                        </div>

                        @if ($payment->status->value === 'pending')
                            @can('orders.resend_bank_details')
                                @if ($ibanSent)
                                    {{-- Confirmed Green State Card after IBAN validation --}}
                                    <div class="p-4 bg-emerald-50 border-2 border-emerald-700 rounded-[6px] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="space-y-1 text-xs text-[#0A0A0A]">
                                            <div class="flex items-center gap-2 text-emerald-800 font-display font-extrabold text-sm uppercase">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M20 6 9 17l-5-5"/></svg>
                                                <span>Dados bancários enviados ao cliente</span>
                                            </div>
                                            <p class="text-[#525252]">
                                                Enviado para <strong>{{ $order->customer_email }}</strong>@if($verifiedAtFormatted) em {{ $verifiedAtFormatted }}@endif
                                            </p>
                                            <p class="pt-1">
                                                <strong>IBAN:</strong> <span class="font-mono font-bold">{{ $payload['iban'] ?? '' }}</span> ·
                                                <strong>Titular:</strong> {{ $payload['beneficiary'] ?? '' }}
                                                @if (! empty($payload['bic']))
                                                    · <strong>BIC:</strong> <span class="font-mono font-bold">{{ $payload['bic'] }}</span>
                                                @endif
                                                · <strong>Motivo:</strong> <span class="font-mono font-bold">{{ $payload['motif'] ?? $order->reference }}</span>
                                            </p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="editIban = !editIban"
                                            class="shrink-0 px-3.5 py-2 bg-white border border-emerald-800 text-emerald-900 hover:bg-emerald-800 hover:text-white font-bold text-xs uppercase rounded transition cursor-pointer"
                                            x-text="editIban ? 'Fechar edição' : 'Modificar / Reenviar'"
                                        >
                                            Modificar / Reenviar
                                        </button>
                                    </div>
                                @endif

                                <form
                                    x-show="editIban"
                                    @if($ibanSent) x-cloak @endif
                                    action="{{ route('admin.orders.resend-bank-details', $order) }}"
                                    method="POST"
                                    class="p-4 bg-white border-2 border-[#0A0A0A] rounded-[6px] space-y-3"
                                >
                                    @csrf
                                    <p class="font-display font-extrabold text-xs uppercase tracking-wider text-[#0A0A0A]">
                                        {{ $ibanSent ? 'Modificar ou Reenviar IBAN para ' . $order->customer_email : 'Verificação & Envio Manual de IBAN para ' . $order->customer_email }}
                                    </p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        <div>
                                            <label class="block font-bold uppercase mb-1">IBAN *</label>
                                            <input type="text" name="iban" required placeholder="PT50 ..." value="{{ old('iban', $payload['iban'] ?? '') }}" class="w-full h-9 px-2.5 font-mono border border-[#D4D4D4] rounded">
                                        </div>
                                        <div>
                                            <label class="block font-bold uppercase mb-1">Titular *</label>
                                            <input type="text" name="beneficiary" required value="{{ old('beneficiary', $payload['beneficiary'] ?? 'Mário & Félix – Comércio de Madeiras, Lda.') }}" class="w-full h-9 px-2.5 border border-[#D4D4D4] rounded">
                                        </div>
                                        <div>
                                            <label class="block font-bold uppercase mb-1">BIC</label>
                                            <input type="text" name="bic" placeholder="Ex.: BCOMPTPL (opcional)" value="{{ old('bic', $payload['bic'] ?? '') }}" class="w-full h-9 px-2.5 font-mono border border-[#D4D4D4] rounded">
                                        </div>
                                        <div>
                                            <label class="block font-bold uppercase mb-1">Motivo *</label>
                                            <input type="text" name="motif" required value="{{ old('motif', $payload['motif'] ?? $order->reference) }}" class="w-full h-9 px-2.5 font-mono border border-[#D4D4D4] rounded">
                                        </div>
                                    </div>
                                    <label class="flex items-center gap-2 text-xs font-bold text-[#0A0A0A] cursor-pointer">
                                        <input type="checkbox" name="admin_verified" value="1" required class="w-4 h-4 accent-[#DC2626]">
                                        <span>Dou o meu OK após verificação da encomenda e dos dados bancários (autorizar envio)</span>
                                    </label>
                                    <button type="submit" class="px-4 py-2 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-xs uppercase rounded cursor-pointer">
                                        {{ $ibanSent ? 'Confirmar e Reenviar IBAN ao cliente' : 'Dar OK e Enviar IBAN ao cliente' }}
                                    </button>
                                </form>
                            @endcan
                        @endif
                    </div>
                @endforeach
            </section>

            {{-- Shipments --}}
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-4">
                <h2 class="font-display font-black text-base">Expedição &amp; Rastreio</h2>
                @foreach ($order->shipments as $shipment)
                    <div class="p-3 bg-[#F3F3F3] rounded text-xs">
                        <strong>{{ $shipment->carrier }}</strong> · {{ $shipment->status->label() }}
                        @if ($shipment->tracking_number) · Tracking: <span class="font-mono">{{ $shipment->tracking_number }}</span> @endif
                    </div>
                @endforeach
                @can('orders.manage')
                    <form action="{{ route('admin.orders.shipments.store', $order) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2">
                        @csrf
                        <input type="text" name="carrier" required placeholder="Transportadora *" class="h-9 px-2.5 text-xs border border-[#D4D4D4] rounded">
                        <input type="text" name="tracking_number" placeholder="N.º de seguimento" class="h-9 px-2.5 text-xs border border-[#D4D4D4] rounded">
                        <button type="submit" class="h-9 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">Registar expedição</button>
                    </form>
                @endcan
            </section>
        </div>

        {{-- Right Sidebar: Status + Addresses + History --}}
        <aside class="lg:col-span-4 space-y-6">
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-3">
                @csrf
                @method('PATCH')
                <h2 class="font-display font-black text-base">Estado da encomenda</h2>
                <select name="status" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px] bg-white">
                    @foreach ($statuses as $st)
                        <option value="{{ $st->value }}" @selected($order->status === $st)>{{ $st->label() }}</option>
                    @endforeach
                </select>
                <input type="text" name="comment" placeholder="Nota interna (opcional)" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                <button type="submit" class="w-full py-2.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded-[6px] cursor-pointer">
                    Atualizar estado
                </button>
            </form>

            @foreach ($order->addresses as $addr)
                <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 text-xs space-y-1">
                    <p class="font-display font-extrabold uppercase text-sm mb-2">Morada de {{ $addr->type === 'shipping' ? 'Entrega' : 'Faturação' }}</p>
                    <p class="font-semibold">{{ $addr->first_name }} {{ $addr->last_name }}</p>
                    <p>{{ $addr->address_line_1 }} {{ $addr->address_line_2 }}</p>
                    <p>{{ $addr->postal_code }} {{ $addr->city }} ({{ $addr->district }})</p>
                    <p>{{ $addr->phone }}</p>
                </div>
            @endforeach
        </aside>
    </div>
@endsection
