@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', 'O seu carrinho — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-10">
        <h1 class="font-display font-black text-3xl sm:text-4xl text-[#0A0A0A] mb-8">O seu carrinho</h1>

        @if (! $cart || $cart->items->isEmpty())
            <div class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[10px] p-10 text-center max-w-xl">
                <p class="font-display font-bold text-lg text-[#0A0A0A] mb-2">O seu carrinho está vazio.</p>
                <p class="text-sm text-[#525252] mb-6">Explore as nossas paletes de lenha, briquetes, pellets e salamandras.</p>
                <a href="{{ route('collections.show', 'all') }}" class="inline-block px-7 py-3.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-black text-sm uppercase rounded-[6px] transition">
                    Continuar a comprar
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Left Column: Items + Upsell + Delivery Note --}}
                <div class="lg:col-span-8 space-y-6">
                    <div class="border-2 border-[#0A0A0A] rounded-[8px] divide-y divide-[#E5E5E5] bg-white overflow-hidden">
                        @foreach ($cart->items as $item)
                            @php
                                $variant = $item->variant;
                                $product = $variant->product;
                                $lineTotal = (float) $variant->price * $item->quantity;
                            @endphp
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    @php
                                        $cartImg = asset('images/product-lenha.svg');
                                        if ($product->primaryImage) {
                                            $rawCartPath = $product->primaryImage->path;
                                            $cartImg = str_starts_with($rawCartPath, 'images/') ? asset($rawCartPath) : asset('storage/' . $rawCartPath);
                                        }
                                    @endphp
                                    <a href="{{ route('products.show', $product->slug) }}" class="w-20 h-20 bg-[#F5F5F5] border border-[#E5E5E5] rounded-[6px] shrink-0 flex items-center justify-center p-1.5">
                                        <img src="{{ $cartImg }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain">
                                    </a>
                                    <div>
                                        <a href="{{ route('products.show', $product->slug) }}" class="font-heading font-semibold text-[#0A0A0A] hover:text-[#DC2626] text-sm sm:text-base">
                                            {{ $product->name }}
                                        </a>
                                        <p class="text-xs text-[#525252] mt-0.5">{{ $variant->label }} · SKU {{ $variant->sku }}</p>
                                        <p class="text-xs font-semibold text-[#0A0A0A] mt-1">{{ Format::eur($variant->price) }} / unidade</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-5">
                                    <form action="{{ route('cart.items.update', $item) }}" method="POST" class="flex items-center border-2 border-[#0A0A0A] rounded-[6px]">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ max(0, $item->quantity - 1) }}" class="w-8 h-9 font-bold hover:bg-[#F3F3F3] cursor-pointer">−</button>
                                        <span class="w-10 text-center text-sm font-display font-extrabold">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="w-8 h-9 font-bold hover:bg-[#F3F3F3] cursor-pointer">+</button>
                                    </form>

                                    <div class="text-right min-w-[90px]">
                                        <p class="font-display font-black text-base text-[#0A0A0A]">{{ Format::eur($lineTotal) }}</p>
                                        <form action="{{ route('cart.items.remove', $item) }}" method="POST" class="mt-0.5">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-[#525252] hover:text-red-700 underline cursor-pointer">Remover</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Upsell: Junte à mesma entrega --}}
                    @if ($upsellProduct && $upsellProduct->activeVariants->isNotEmpty())
                        @php $upsellVariant = $upsellProduct->activeVariants->first(); @endphp
                        <div class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="font-display font-extrabold text-xs uppercase tracking-wider text-[#DC2626]">Junte à mesma entrega</p>
                                <p class="font-heading font-semibold text-sm text-[#0A0A0A] mt-1">{{ $upsellProduct->name }}</p>
                                <p class="text-xs text-[#525252] mt-0.5">Os portes ficam iguais: {{ Format::eur($summary['shipping']) }} por encomenda.</p>
                            </div>
                            <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-3 shrink-0">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $upsellVariant->id }}">
                                <span class="font-display font-black text-lg text-[#0A0A0A]">{{ Format::eur($upsellVariant->price) }}</span>
                                <button type="submit" class="px-4 py-2.5 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[6px] transition cursor-pointer">
                                    Adicionar
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Delivery Note --}}
                    <form action="{{ route('cart.note') }}" method="POST" class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-3">
                        @csrf
                        <label for="delivery_note" class="block font-display font-extrabold text-sm text-[#0A0A0A]">
                            Nota para a entrega (opcional)
                        </label>
                        <textarea
                            id="delivery_note"
                            name="delivery_note"
                            rows="2"
                            placeholder="Ex.: portão verde, ligar 30 min antes"
                            class="w-full p-3 text-sm border border-[#D4D4D4] rounded-[6px] focus:outline-none focus:border-[#0A0A0A]"
                        >{{ old('delivery_note', $cart->delivery_note) }}</textarea>
                        <button type="submit" class="px-4 py-2 bg-[#F3F3F3] hover:bg-[#DC2626] border border-[#0A0A0A] font-display font-bold text-xs uppercase rounded-[6px] transition cursor-pointer">
                            Atualizar carrinho
                        </button>
                    </form>
                </div>

                {{-- Right Column: Resumo --}}
                <aside class="lg:col-span-4 bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
                    <h2 class="font-display font-black text-xl text-[#0A0A0A] pb-3 border-b border-[#E5E5E5]">Resumo</h2>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[#525252]">Subtotal</span>
                            <span class="font-semibold text-[#0A0A0A]">{{ Format::eur($summary['subtotal']) }}</span>
                        </div>
                        @if ($summary['discount'] > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Desconto ({{ $cart->coupon?->code }})</span>
                                <span class="font-semibold">-{{ Format::eur($summary['discount']) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-[#525252]">Entrega em palete</span>
                            <span class="font-semibold text-[#0A0A0A]">{{ Format::eur($summary['shipping']) }}</span>
                        </div>
                        <div class="flex justify-between text-xs text-[#525252]">
                            <span>Peso total estimado</span>
                            <span>{{ Format::kg($summary['total_weight_kg']) }}</span>
                        </div>
                    </div>

                    <div class="border-t-2 border-[#0A0A0A] pt-4">
                        <div class="flex justify-between items-baseline">
                            <span class="font-display font-black text-lg text-[#0A0A0A]">Total</span>
                            <span class="font-display font-black text-2xl text-[#0A0A0A]">{{ Format::eur($summary['total']) }}</span>
                        </div>
                        <p class="text-xs text-[#525252] mt-1">
                            IVA incluído ({{ Format::eur($summary['tax_amount']) }})
                        </p>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full text-center py-4 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-black text-base uppercase rounded-[6px] transition">
                        Finalizar compra
                    </a>

                    <a href="{{ route('collections.show', 'all') }}" class="block w-full text-center py-2.5 text-xs font-bold text-[#0A0A0A] hover:text-[#0A0A0A] underline">
                        Continuar a comprar
                    </a>
                </aside>
            </div>
        @endif
    </div>
@endsection
