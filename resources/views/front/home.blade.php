@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', 'Mário & Félix — Lenha à palete, Briquetes, Pellets e Salamandras')

@section('content')
    {{-- 1. Asymmetric Split Hero (.le-top) + Yellow Trust Strip (.le-bar) --}}
    <section class="max-w-[1320px] mx-auto px-4 sm:px-6 pt-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
            {{-- Left Main Hero Card --}}
            <div class="lg:col-span-8 relative rounded-[10px] overflow-hidden border-2 border-[#0A0A0A] min-h-[380px] sm:min-h-[440px] flex items-end">
                <img
                    src="{{ asset($heroBanner?->image_path ?? 'images/lobolenha/home/hero-lenha.jpg') }}"
                    alt="Pilha de lenha rachada"
                    class="absolute inset-0 w-full h-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#0A0A0A]/88 via-[#0A0A0A]/55 to-[#0A0A0A]/15"></div>
                <div class="relative z-10 p-6 sm:p-10 max-w-xl">
                    <span class="inline-block bg-[#DC2626] text-white font-display font-black text-xs uppercase tracking-wider px-3 py-1 rounded-[4px] mb-4">
                        {{ $heroBanner?->badge_text ?? 'Stock de inverno' }}
                    </span>
                    <h1 class="font-display font-black text-3xl sm:text-5xl text-white leading-[1.05] tracking-tight mb-4">
                        {{ $heroBanner?->title ?? 'Lenha à palete, preço direto.' }}
                    </h1>
                    <p class="text-[#E5E5E5] text-base sm:text-lg leading-relaxed mb-6">
                        {{ $heroBanner?->subtitle ?? 'Faia, carvalho, briquetes de dia e de noite. Entregue em sua casa.' }}
                    </p>
                    <a href="{{ $heroBanner?->cta_url ?? route('collections.show', 'all') }}" class="inline-flex items-center gap-2 bg-[#DC2626] hover:bg-[#DC2626] text-white hover:text-white font-display font-black text-sm sm:text-base px-6 py-3.5 rounded-[6px] transition">
                        <span>{{ $heroBanner?->cta_label ?? 'Ver paletes' }}</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            {{-- Right 2 Stacked Promo Tiles (with exact product thumbnails) --}}
            <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                <a href="{{ $promoTop?->cta_url ?? route('products.show', 'palete-briquetes-noite-eo2') }}" class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[10px] p-5 flex items-center justify-between gap-4 hover:border-[#DC2626] transition">
                    <div class="flex flex-col justify-between h-full">
                        <div>
                            <p class="font-display font-black text-xl text-[#0A0A0A] leading-tight">
                                {{ $promoTop?->title ?? 'Briquetes de noite' }}
                            </p>
                            <p class="text-sm text-neutral-600 mt-1">
                                {{ $promoTop?->subtitle ?? 'Palete EO2 de longa duração' }}
                            </p>
                        </div>
                        <p class="font-display font-black text-3xl text-[#DC2626] mt-4">
                            {{ Format::eur($promoTop?->highlight_price ?? 371.70) }}
                        </p>
                    </div>
                    <img
                        src="{{ asset($promoTop?->image_path ?? 'images/lobolenha/home/promo-briquetes-noite.jpg') }}"
                        alt="{{ $promoTop?->title ?? 'Briquetes de noite' }}"
                        class="w-28 h-28 object-cover rounded-[6px] border border-[#0A0A0A]/15 shrink-0"
                    >
                </a>

                <a href="{{ $promoBottom?->cta_url ?? route('products.show', 'salamandra-nera-13kw') }}" class="bg-[#0A0A0A] text-white border-2 border-[#0A0A0A] rounded-[10px] p-5 flex items-center justify-between gap-4 hover:border-[#DC2626] transition">
                    <div class="flex flex-col justify-between h-full">
                        <div>
                            <p class="font-display font-black text-xl text-white leading-tight">
                                {{ $promoBottom?->title ?? 'Salamandra Nera 13 kW' }}
                            </p>
                            <p class="text-sm text-[#A3A3A3] mt-1">
                                {{ $promoBottom?->subtitle ?? 'Salamandra a lenha Plamen' }}
                            </p>
                        </div>
                        <p class="font-display font-black text-3xl text-[#DC2626] mt-4">
                            {{ Format::eur($promoBottom?->highlight_price ?? 1134.70) }}
                        </p>
                    </div>
                    <img
                        src="{{ asset($promoBottom?->image_path ?? 'images/lobolenha/home/promo-salamandra-nera.jpg') }}"
                        alt="{{ $promoBottom?->title ?? 'Salamandra Nera 13 kW' }}"
                        class="w-28 h-28 object-cover rounded-[6px] border border-white/15 shrink-0"
                    >
                </a>
            </div>
        </div>

        {{-- Yellow Trust Strip (.le-bar) --}}
        <div class="mt-4 bg-[#DC2626] border-2 border-[#0A0A0A] rounded-[6px] px-5 py-3.5 grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs sm:text-sm font-display font-extrabold text-white">
            @foreach (['Entrega em palete', 'Lenha seca', 'Pagamento seguro', 'Empresa portuguesa'] as $arg)
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
                    <span>{{ $arg }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 2. Mais vendidos --}}
    <section class="max-w-[1320px] mx-auto px-3 sm:px-6 mt-10 sm:mt-14">
        <div class="flex items-end justify-between mb-4 sm:mb-6">
            <h2 class="font-display font-black text-2xl sm:text-3xl text-[#0A0A0A] uppercase tracking-tight">Mais vendidos</h2>
            <a href="{{ route('collections.show', 'all') }}" class="text-xs sm:text-sm font-bold text-[#0A0A0A] hover:text-[#DC2626] underline underline-offset-4 shrink-0">
                Ver todos
            </a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            @foreach ($bestsellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    {{-- 3. B2B / Bulk Banner (with exact fire background photo) --}}
    <section class="max-w-[1320px] mx-auto px-4 sm:px-6 mt-14">
        <div class="relative rounded-[10px] overflow-hidden border-2 border-[#0A0A0A] p-7 sm:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <img
                src="{{ asset('images/lobolenha/home/b2b-banner.jpg') }}"
                alt="Fogo de lenha numa salamandra"
                class="absolute inset-0 w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#0A0A0A]/90 via-[#0A0A0A]/75 to-[#0A0A0A]/45"></div>
            <div class="relative z-10">
                <span class="inline-block bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase tracking-wider px-2.5 py-1 rounded-[4px] mb-2">
                    Profissionais &amp; Grandes Volumes
                </span>
                <h2 class="font-display font-black text-2xl sm:text-3xl text-white">
                    Profissional ou grande volume?
                </h2>
                <p class="text-sm sm:text-base text-[#E5E5E5] mt-1">
                    Várias paletes, restaurante, padaria: peça um orçamento.
                </p>
            </div>
            <a href="{{ route('quote.create') }}" class="relative z-10 shrink-0 bg-[#DC2626] hover:bg-[#DC2626] text-white hover:text-white font-display font-black text-sm uppercase px-7 py-4 rounded-[6px] transition">
                Pedir orçamento
            </a>
        </div>
    </section>

    {{-- 4. Comprar por categoria (8 exact tiles with exact photos & subtitles) --}}
    <section class="max-w-[1320px] mx-auto px-3 sm:px-6 mt-10 sm:mt-14">
        <div class="flex items-end justify-between mb-4 sm:mb-6">
            <h2 class="font-display font-black text-2xl sm:text-3xl text-[#0A0A0A] uppercase tracking-tight">Comprar por categoria</h2>
            <a href="{{ route('collections.index') }}" class="text-xs sm:text-sm font-bold text-[#0A0A0A] hover:text-[#DC2626] underline underline-offset-4 shrink-0">
                Ver todas
            </a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach ($featuredCategories as $cat)
                <a href="{{ route('collections.show', $cat->slug) }}" class="group bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] overflow-hidden flex flex-col hover:border-[#DC2626] transition">
                    <div class="aspect-[16/10] bg-white overflow-hidden flex items-center justify-center">
                        @if ($cat->image_path)
                            <img
                                src="{{ asset($cat->image_path) }}"
                                alt="{{ $cat->name }}"
                                class="w-full h-full {{ str_ends_with($cat->image_path, '.png') ? 'object-contain p-2 sm:p-3' : 'object-cover' }} group-hover:scale-105 transition duration-300"
                            >
                        @endif
                    </div>
                    <div class="p-2.5 sm:p-4 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="font-display font-black text-sm sm:text-base text-[#0A0A0A] leading-tight">{{ $cat->name }}</h3>
                            @if ($cat->description)
                                <p class="hidden sm:block text-xs text-[#525252] mt-0.5">{{ $cat->description }}</p>
                            @endif
                        </div>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#0A0A0A] shrink-0 group-hover:translate-x-1 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 5. Salamandras (exact 4 stoves from lobolenha.pt homepage) --}}
    @if ($salamandras->isNotEmpty())
        <section class="max-w-[1320px] mx-auto px-3 sm:px-6 mt-10 sm:mt-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-4 sm:mb-6">
                <div>
                    <h2 class="font-display font-black text-2xl sm:text-3xl text-[#0A0A0A] uppercase tracking-tight">Salamandras</h2>
                    <p class="text-xs sm:text-sm text-[#525252] mt-1">De 5,5 a 15 kW, a lenha, a pellets ou mistas.</p>
                </div>
                <a href="{{ route('collections.show', 'salamandras') }}" class="text-xs sm:text-sm font-bold text-[#0A0A0A] hover:text-[#DC2626] underline underline-offset-4">
                    Ver todas
                </a>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach ($salamandras as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- 6. Como funciona (Dark #0A0A0A Section) --}}
    <section class="max-w-[1320px] mx-auto px-4 sm:px-6 mt-16">
        <div class="bg-[#0A0A0A] text-white rounded-[12px] p-8 sm:p-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-xs font-display font-extrabold uppercase tracking-widest text-[#DC2626] mb-1">Simples e direto</p>
                    <h2 class="font-display font-black text-3xl sm:text-4xl text-white">Como funciona</h2>
                </div>
                <a href="{{ route('collections.show', 'all') }}" class="inline-flex items-center justify-center bg-[#DC2626] hover:bg-[#DC2626] text-white hover:text-white font-display font-black text-sm uppercase px-6 py-3.5 rounded-[6px] transition">
                    Começar a encomenda
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="border-t border-white/15 pt-5">
                    <span class="font-display font-black text-4xl text-[#DC2626]">01</span>
                    <h3 class="font-display font-extrabold text-xl text-white mt-2">Escolha</h3>
                    <p class="text-sm text-[#A3A3A3] mt-2 leading-relaxed">
                        Selecione a lenha, briquetes, pellets ou salamandra ideal e o número de paletes pretendido.
                    </p>
                </div>
                <div class="border-t border-white/15 pt-5">
                    <span class="font-display font-black text-4xl text-[#DC2626]">02</span>
                    <h3 class="font-display font-extrabold text-xl text-white mt-2">Encomende</h3>
                    <p class="text-sm text-[#A3A3A3] mt-2 leading-relaxed">
                        Conclua a sua encomenda em poucos minutos, com ou sem conta, e efetue a transferência bancária.
                    </p>
                </div>
                <div class="border-t border-white/15 pt-5">
                    <span class="font-display font-black text-4xl text-[#DC2626]">03</span>
                    <h3 class="font-display font-extrabold text-xl text-white mt-2">Receba</h3>
                    <p class="text-sm text-[#A3A3A3] mt-2 leading-relaxed">
                        Entregamos em palete diretamente à sua porta em Portugal continental com agendamento prévio.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
