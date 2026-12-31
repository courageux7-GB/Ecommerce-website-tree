@extends('layouts.front')

@php
    use App\Support\Format;

    $categorySlug = $product->category?->slug ?? '';
    $fallbackImg = match (true) {
        str_contains($categorySlug, 'briquete') => asset('images/product-briquetes.svg'),
        str_contains($categorySlug, 'salamandra'), str_contains($categorySlug, 'caldeira') => asset('images/product-salamandra.svg'),
        default => asset('images/product-lenha.svg'),
    };
    $primaryImgSrc = $fallbackImg;
    if ($product->images->first()) {
        $rawPath = $product->images->first()->path;
        $primaryImgSrc = str_starts_with($rawPath, 'images/') ? asset($rawPath) : asset('storage/' . $rawPath);
    }

    $variantsPayload = $product->activeVariants->map(fn ($v) => [
        'id' => $v->id,
        'sku' => $v->sku,
        'label' => $v->label,
        'price' => (float) $v->price,
        'weight_kg' => (float) $v->weight_kg,
        'packaging' => $v->packaging,
        'stock' => (int) $v->stock_quantity,
    ])->values();
@endphp

@section('title', $product->name . ' — Mário & Félix')

@push('head')
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => strip_tags((string) ($product->description ?: $product->short_description ?: $product->name)),
        'image' => [$primaryImgSrc],
        'sku' => $defaultVariant?->sku,
        'brand' => [
            '@type' => 'Brand',
            'name' => $product->brand ?: 'Mário & Félix',
        ],
        'offers' => $product->activeVariants->map(fn ($v) => [
            '@type' => 'Offer',
            'sku' => $v->sku,
            'url' => route('products.show', $product->slug),
            'priceCurrency' => 'EUR',
            'price' => number_format((float) $v->price, 2, '.', ''),
            'itemCondition' => 'https://schema.org/NewCondition',
            'availability' => $v->stock_quantity > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'shippingDetails' => [
                '@type' => 'OfferShippingDetails',
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => number_format((float) $defaultShippingPrice, 2, '.', ''),
                    'currency' => 'EUR',
                ],
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'PT',
                ],
            ],
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <div
        class="max-w-[1320px] mx-auto px-4 sm:px-6 py-8"
        x-data="{
            variants: @js($variantsPayload),
            selectedId: {{ $defaultVariant?->id ?? 'null' }},
            qty: 1,
            get selected() {
                return this.variants.find(v => v.id === this.selectedId) || this.variants[0];
            },
            formatEur(val) {
                return '€' + Number(val || 0).toLocaleString('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            formatKg(val) {
                return Number(val || 0).toLocaleString('pt-PT', { maximumFractionDigits: 1 }) + ' kg';
            }
        }"
    >
        {{-- Breadcrumb --}}
        <nav class="text-xs text-[#525252] mb-6 flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-[#0A0A0A]">Início</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('collections.show', $product->category->slug) }}" class="hover:text-[#0A0A0A]">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-[#0A0A0A] font-semibold">{{ $product->name }}</span>
        </nav>

        {{-- Main PDP Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Gallery --}}
            <div class="lg:col-span-6">
                <div class="bg-[#F5F5F5] border-2 border-[#0A0A0A] rounded-[10px] p-6 aspect-[4/3] flex items-center justify-center">
                    <img src="{{ $primaryImgSrc }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                </div>
            </div>

            {{-- Right Buy Box --}}
            <div class="lg:col-span-6 space-y-5">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#525252]">{{ $product->brand }}</span>
                        @if ($product->badge_text)
                            <span class="bg-[#DC2626] text-white font-display font-extrabold text-[11px] uppercase px-2.5 py-0.5 rounded-[4px]">
                                {{ $product->badge_text }}
                            </span>
                        @endif
                    </div>
                    <h1 class="font-display font-black text-2xl sm:text-3xl text-[#0A0A0A] leading-tight">
                        {{ $product->name }}
                    </h1>
                    <p class="text-xs text-[#525252] mt-1.5">
                        Ref.: <span class="font-mono font-semibold text-[#0A0A0A]" x-text="selected?.sku"></span>
                    </p>
                </div>

                {{-- Price & Price per kg --}}
                <div class="flex items-baseline gap-3">
                    <p class="font-display font-black text-4xl text-[#0A0A0A]" x-text="formatEur(selected?.price)"></p>
                    <template x-if="selected && selected.weight_kg > 0">
                        <span class="text-sm font-medium text-[#525252]" x-text="'≈ ' + formatEur(selected.price / selected.weight_kg) + ' / kg'"></span>
                    </template>
                </div>

                {{-- 3 Highlight Tiles --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-[#F3F3F3] border border-[#D4D4D4] rounded-[6px] p-3 text-center">
                        <p class="font-display font-black text-base text-[#0A0A0A]" x-text="formatKg(selected?.weight_kg)"></p>
                        <p class="text-[11px] text-[#525252]">peso total</p>
                    </div>
                    <div class="bg-[#F3F3F3] border border-[#D4D4D4] rounded-[6px] p-3 text-center">
                        <p class="font-display font-black text-base" :class="selected?.stock > 0 ? 'text-emerald-700' : 'text-red-700'" x-text="selected?.stock > 0 ? 'Em stock' : 'Esgotado'"></p>
                        <p class="text-[11px] text-[#525252]">disponibilidade</p>
                    </div>
                    <div class="bg-[#F3F3F3] border border-[#D4D4D4] rounded-[6px] p-3 text-center">
                        <p class="font-display font-black text-base text-[#0A0A0A]">Palete</p>
                        <p class="text-[11px] text-[#525252]">entrega à porta</p>
                    </div>
                </div>

                {{-- Variant Selector & Add to Cart Form --}}
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="variant_id" :value="selected?.id">

                    @if ($product->activeVariants->count() > 1)
                        <div>
                            <label class="block font-display font-extrabold text-xs uppercase tracking-wider text-[#0A0A0A] mb-2">
                                Opção / Quantidade
                            </label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <template x-for="variant in variants" :key="variant.id">
                                    <button
                                        type="button"
                                        @click="selectedId = variant.id"
                                        :class="selectedId === variant.id ? 'border-[#0A0A0A] bg-[#DC2626] text-white' : 'border-[#D4D4D4] bg-white text-[#0A0A0A] hover:border-[#0A0A0A]'"
                                        class="border-2 rounded-[6px] px-3.5 py-2.5 text-left transition cursor-pointer"
                                    >
                                        <span class="block font-display font-extrabold text-sm" x-text="variant.label"></span>
                                        <span class="block text-xs font-bold mt-0.5" x-text="formatEur(variant.price)"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    @endif

                    {{-- Quantity Stepper + Live Total --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                        <div class="inline-flex items-center border-2 border-[#0A0A0A] rounded-[6px] bg-white">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-10 h-11 font-bold text-lg hover:bg-[#F3F3F3] cursor-pointer">−</button>
                            <input type="number" name="quantity" x-model.number="qty" min="1" max="50" class="w-14 h-11 text-center font-display font-extrabold text-base border-x border-[#D4D4D4] focus:outline-none">
                            <button type="button" @click="qty = Math.min(50, qty + 1)" class="w-10 h-11 font-bold text-lg hover:bg-[#F3F3F3] cursor-pointer">+</button>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-[#525252]">Total estimado</p>
                            <p class="font-display font-black text-lg text-[#0A0A0A]">
                                <span x-text="formatEur((selected?.price || 0) * qty)"></span>
                                <span class="text-xs font-semibold text-[#525252]" x-text="' · ' + formatKg((selected?.weight_kg || 0) * qty)"></span>
                            </p>
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="!selected || selected.stock <= 0"
                        class="w-full py-4 bg-[#0A0A0A] hover:bg-[#DC2626] disabled:bg-[#D4D4D4] disabled:text-[#525252] text-white font-display font-black text-base uppercase tracking-wide rounded-[6px] transition cursor-pointer"
                    >
                        Adicionar ao carrinho
                    </button>
                </form>

                {{-- B2B Quote CTA --}}
                @if ($product->allow_quote_request)
                    <a
                        href="{{ route('quote.create', ['variant' => $defaultVariant?->id]) }}"
                        :href="'{{ route('quote.create') }}?variant=' + (selected?.id || '')"
                        class="block w-full text-center py-3 border-2 border-[#0A0A0A] bg-[#F3F3F3] hover:bg-[#DC2626] text-[#0A0A0A] hover:text-white font-display font-extrabold text-sm rounded-[6px] transition"
                    >
                        Pedir orçamento para várias paletes
                    </a>
                @endif

                {{-- 4 Trust Tiles --}}
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="border border-[#E5E5E5] rounded-[6px] p-3">
                        <p class="font-display font-extrabold text-xs text-[#0A0A0A]">Pagamento seguro</p>
                        <p class="text-[11px] text-[#525252]">Dados protegidos</p>
                    </div>
                    <div class="border border-[#E5E5E5] rounded-[6px] p-3">
                        <p class="font-display font-extrabold text-xs text-[#0A0A0A]">Ligação SSL</p>
                        <p class="text-[11px] text-[#525252]">Dados encriptados</p>
                    </div>
                    <div class="border border-[#E5E5E5] rounded-[6px] p-3">
                        <p class="font-display font-extrabold text-xs text-[#0A0A0A]">Devolução em 14 dias</p>
                        <p class="text-[11px] text-[#525252]">Direito legal de livre resolução</p>
                    </div>
                    <div class="border border-[#E5E5E5] rounded-[6px] p-3">
                        <p class="font-display font-extrabold text-xs text-[#0A0A0A]">Entrega em palete</p>
                        <p class="text-[11px] text-[#525252]">{{ Format::eur($defaultShippingPrice) }} · Portugal continental</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Technical Attributes Table (Descrição e características) --}}
        <section class="mt-14 border-t-2 border-[#0A0A0A] pt-10">
            <h2 class="font-display font-black text-2xl text-[#0A0A0A] mb-4">Descrição e características</h2>
            @if ($product->description)
                <p class="text-sm sm:text-base text-[#0A0A0A] leading-relaxed max-w-3xl mb-6">{{ $product->description }}</p>
            @endif

            @if ($defaultVariant && $defaultVariant->attributeValues->isNotEmpty())
                <div class="max-w-2xl border-2 border-[#0A0A0A] rounded-[8px] overflow-hidden">
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-[#E5E5E5]">
                            <tr class="bg-[#F3F3F3]/60">
                                <th class="text-left px-4 py-3 font-semibold text-[#0A0A0A] w-1/2">SKU</th>
                                <td class="px-4 py-3 text-[#0A0A0A]" x-text="selected?.sku"></td>
                            </tr>
                            @if ($defaultVariant->packaging)
                                <tr>
                                    <th class="text-left px-4 py-3 font-semibold text-[#0A0A0A]">Acondicionamento</th>
                                    <td class="px-4 py-3 text-[#0A0A0A]" x-text="selected?.packaging || '{{ $defaultVariant->packaging }}'"></td>
                                </tr>
                            @endif
                            @foreach ($defaultVariant->attributeValues as $av)
                                <tr class="{{ $loop->even ? 'bg-[#F3F3F3]/40' : 'bg-white' }}">
                                    <th class="text-left px-4 py-3 font-semibold text-[#0A0A0A]">{{ $av->attribute->name }}</th>
                                    <td class="px-4 py-3 text-[#0A0A0A]">{{ $av->value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-14">
                <h2 class="font-display font-black text-2xl text-[#0A0A0A] mb-6">Produtos relacionados</h2>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                    @foreach ($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
