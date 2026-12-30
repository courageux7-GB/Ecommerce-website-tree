@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', 'Finalizar compra — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-10" x-data="{ differentBilling: {{ old('different_billing_address') ? 'true' : 'false' }} }">
        <h1 class="font-display font-black text-3xl text-[#0A0A0A] mb-8">Finalizar compra</h1>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            {{-- Left Column: Checkout Form --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- Contacto --}}
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-black text-lg text-[#0A0A0A]">Contacto</h2>
                        @guest
                            <a href="{{ route('login') }}" class="text-xs font-bold text-[#DC2626] hover:underline">Iniciar sessão</a>
                        @endguest
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">E-mail *</label>
                        <input type="email" id="email" name="email" required value="{{ old('email', Auth::user()?->email) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                    </div>
                </section>

                {{-- Entrega --}}
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
                    <h2 class="font-display font-black text-lg text-[#0A0A0A]">Entrega</h2>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">País/região</label>
                        <select name="shipping_country_code" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] bg-[#F3F3F3]">
                            <option value="PT" selected>Portugal</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Nome próprio *</label>
                            <input type="text" name="shipping_first_name" required value="{{ old('shipping_first_name', $defaultAddress?->first_name) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Sobrenome *</label>
                            <input type="text" name="shipping_last_name" required value="{{ old('shipping_last_name', $defaultAddress?->last_name) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Endereço *</label>
                        <input type="text" name="shipping_address_line_1" required placeholder="Adicione um número de porta, caso exista" value="{{ old('shipping_address_line_1', $defaultAddress?->address_line_1) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Andar, fração, etc. (opcional)</label>
                        <input type="text" name="shipping_address_line_2" value="{{ old('shipping_address_line_2', $defaultAddress?->address_line_2) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Código postal *</label>
                            <input type="text" name="shipping_postal_code" required placeholder="2950-057" value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Cidade *</label>
                            <input type="text" name="shipping_city" required value="{{ old('shipping_city', $defaultAddress?->city) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Região *</label>
                            <select name="shipping_district" required class="w-full h-11 px-3 text-sm border border-[#D4D4D4] rounded-[6px] bg-white focus:outline-none focus:border-[#0A0A0A]">
                                <option value="">Selecionar...</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district }}" @selected(old('shipping_district', $defaultAddress?->district) === $district)>{{ $district }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#0A0A0A] mb-1">Telefone (opcional)</label>
                        <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $defaultAddress?->phone ?? Auth::user()?->phone) }}" class="w-full h-11 px-3.5 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]">
                    </div>
                </section>

                {{-- Método de envio --}}
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-3">
                    <h2 class="font-display font-black text-lg text-[#0A0A0A]">Método de envio</h2>
                    @foreach ($shippingOptions as $option)
                        <div class="flex items-center justify-between p-4 border-2 border-[#0A0A0A] bg-[#F3F3F3] rounded-[6px]">
                            <div>
                                <p class="font-display font-extrabold text-sm text-[#0A0A0A]">{{ $option['name'] }}</p>
                                @if ($option['estimated_delivery'])
                                    <p class="text-xs text-[#525252] mt-0.5">Estimativa: {{ $option['estimated_delivery'] }}</p>
                                @endif
                            </div>
                            <span class="font-display font-black text-base text-[#0A0A0A]">{{ Format::eur($option['price']) }}</span>
                        </div>
                    @endforeach
                </section>

                {{-- Pagamento (Transferência Bancária) --}}
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-3">
                    <h2 class="font-display font-black text-lg text-[#0A0A0A]">Pagamento</h2>
                    <input type="hidden" name="payment_method" value="bank_transfer">
                    <div class="border-2 border-[#0A0A0A] rounded-[6px] overflow-hidden">
                        <div class="bg-[#0A0A0A] px-4 py-3 font-display font-extrabold text-sm text-white">
                            Transferência Bancária
                        </div>
                        <div class="p-4 text-sm text-[#0A0A0A] bg-[#F5F5F5] leading-relaxed">
                            Pague por transferência bancária. Após verificação da sua encomenda pela nossa equipa, enviar-lhe-emos os dados bancários (IBAN/BIC) por e-mail para efetuar o pagamento.
                        </div>
                    </div>
                </section>

                {{-- Endereço de faturação --}}
                <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
                    <h2 class="font-display font-black text-lg text-[#0A0A0A]">Endereço de faturação</h2>
                    <div class="space-y-2.5 text-sm">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="different_billing_address" value="0" @click="differentBilling = false" :checked="!differentBilling" class="accent-[#0A0A0A]">
                            <span>O mesmo que o endereço de envio</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="different_billing_address" value="1" @click="differentBilling = true" :checked="differentBilling" class="accent-[#0A0A0A]">
                            <span>Utilizar um endereço de faturação diferente</span>
                        </label>
                    </div>

                    <div x-show="differentBilling" x-cloak class="pt-3 border-t border-[#E5E5E5] space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="billing_first_name" placeholder="Nome próprio" value="{{ old('billing_first_name') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                            <input type="text" name="billing_last_name" placeholder="Sobrenome" value="{{ old('billing_last_name') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        </div>
                        <input type="text" name="billing_address_line_1" placeholder="Endereço" value="{{ old('billing_address_line_1') }}" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="billing_postal_code" placeholder="Código postal" value="{{ old('billing_postal_code') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                            <input type="text" name="billing_city" placeholder="Cidade" value="{{ old('billing_city') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        </div>
                    </div>
                </section>

                <button type="submit" class="w-full py-4 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-black text-base uppercase rounded-[6px] transition cursor-pointer">
                    Confirmar encomenda
                </button>
            </div>

            {{-- Right Column: Order Summary --}}
            <aside class="lg:col-span-5 bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4 sticky top-24">
                <h2 class="font-display font-black text-xl text-[#0A0A0A] pb-3 border-b border-[#D4D4D4]">Resumo da encomenda</h2>

                <div class="space-y-3 divide-y divide-[#D4D4D4]">
                    @foreach ($cart->items as $item)
                        <div class="pt-3 first:pt-0 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-semibold text-[#0A0A0A]">{{ $item->variant->product->name }}</p>
                                <p class="text-xs text-[#525252]">{{ $item->variant->label }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="font-display font-bold text-[#0A0A0A] shrink-0">
                                {{ Format::eur((float) $item->variant->price * $item->quantity) }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#D4D4D4] pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-[#525252]">Subtotal</span>
                        <span class="font-semibold">{{ Format::eur($summary['subtotal']) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#525252]">Envio</span>
                        <span class="font-semibold">{{ Format::eur($summary['shipping']) }}</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-3 border-t-2 border-[#0A0A0A]">
                        <span class="font-display font-black text-lg text-[#0A0A0A]">Total</span>
                        <span class="font-display font-black text-2xl text-[#0A0A0A]">{{ Format::eur($summary['total']) }}</span>
                    </div>
                    <p class="text-xs text-[#525252]">Inclui {{ Format::eur($summary['tax_amount']) }} de IVA ({{ number_format($summary['tax_rate'], 0) }} %)</p>
                </div>
            </aside>
        </form>
    </div>
@endsection
