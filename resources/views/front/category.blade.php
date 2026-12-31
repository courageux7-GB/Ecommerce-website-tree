@extends('layouts.front')

@php use App\Support\Format; @endphp

@section('title', ($category ? $category->name : 'Todos os produtos') . ' — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-3 sm:px-6 py-6 sm:py-8" x-data="{ filtersOpen: false }">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-[#525252] mb-5 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#0A0A0A]">Início</a>
            <span>/</span>
            <span class="text-[#0A0A0A] font-semibold">{{ $category ? $category->name : 'Todos os produtos' }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Left Sidebar Filters --}}
            <aside class="lg:col-span-3 space-y-4 sm:space-y-6">
                <button type="button" @click="filtersOpen = !filtersOpen" class="lg:hidden w-full flex items-center justify-between px-4 py-3 bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] font-display font-extrabold text-sm uppercase text-[#0A0A0A]">
                    <span>Filtros e categorias</span>
                    <svg class="w-4 h-4 transition-transform" :class="filtersOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <form method="GET" action="{{ route('collections.show', $slug) }}" :class="filtersOpen ? 'block' : 'hidden lg:block'" class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-5 space-y-6">
                    <input type="hidden" name="sort" value="{{ $sort }}">

                    <div>
                        <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#0A0A0A] mb-3">Disponibilidade</h2>
                        <label class="flex items-center gap-2.5 text-sm text-[#0A0A0A] cursor-pointer">
                            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="w-4 h-4 rounded border-[#0A0A0A] accent-[#DC2626]" onchange="this.form.submit()">
                            <span>Em stock</span>
                        </label>
                    </div>

                    <div class="border-t border-[#E5E5E5] pt-5">
                        <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#0A0A0A] mb-3">Preço (€)</h2>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs text-[#525252] mb-1">De</label>
                                <input type="number" step="1" min="0" name="price_min" value="{{ request('price_min') }}" placeholder="0" class="w-full h-9 px-2.5 text-sm border border-[#D4D4D4] rounded focus:outline-none focus:border-[#0A0A0A]">
                            </div>
                            <div>
                                <label class="block text-xs text-[#525252] mb-1">Até</label>
                                <input type="number" step="1" min="0" name="price_max" value="{{ request('price_max') }}" placeholder="3000" class="w-full h-9 px-2.5 text-sm border border-[#D4D4D4] rounded focus:outline-none focus:border-[#0A0A0A]">
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <button type="submit" class="px-4 py-2 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded transition cursor-pointer">
                                OK
                            </button>
                            @if (request()->hasAny(['in_stock', 'price_min', 'price_max']))
                                <a href="{{ route('collections.show', $slug) }}" class="text-xs text-[#525252] hover:text-[#0A0A0A] underline">Limpar</a>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-[#E5E5E5] pt-5">
                        <h2 class="font-display font-black text-sm uppercase tracking-wider text-[#0A0A0A] mb-3">Categorias</h2>
                        <ul class="space-y-1.5 text-sm">
                            <li>
                                <a href="{{ route('collections.show', 'all') }}" class="{{ $slug === 'all' ? 'font-bold text-[#DC2626]' : 'text-[#0A0A0A] hover:text-[#DC2626]' }}">
                                    Todos os produtos
                                </a>
                            </li>
                            @foreach ($sidebarCategories as $cat)
                                <li>
                                    <a href="{{ route('collections.show', $cat->slug) }}" class="{{ $slug === $cat->slug ? 'font-bold text-[#DC2626]' : 'text-[#0A0A0A] hover:text-[#DC2626]' }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </form>

                {{-- Sidebar Delivery Notice --}}
                <div class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-4 text-xs text-[#0A0A0A] leading-relaxed">
                    <p class="font-display font-extrabold uppercase mb-1">Entrega em palete</p>
                    <p>Entrega em palete: <strong>{{ Format::eur($defaultShippingPrice) }}</strong> por encomenda, em Portugal continental. Devolução em 14 dias.</p>
                </div>
            </aside>

            {{-- Right Product Listing --}}
            <div class="lg:col-span-9">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 mb-6 border-b border-[#E5E5E5]">
                    <div>
                        <h1 class="font-display font-black text-3xl text-[#0A0A0A]">
                            {{ $category ? $category->name : 'Todos os produtos' }}
                        </h1>
                        <p class="text-sm text-[#525252] mt-1">{{ $products->total() }} produto(s)</p>
                    </div>

                    <form method="GET" action="{{ route('collections.show', $slug) }}" class="flex items-center gap-2">
                        @if (request()->boolean('in_stock'))
                            <input type="hidden" name="in_stock" value="1">
                        @endif
                        @if (request('price_min'))
                            <input type="hidden" name="price_min" value="{{ request('price_min') }}">
                        @endif
                        @if (request('price_max'))
                            <input type="hidden" name="price_max" value="{{ request('price_max') }}">
                        @endif
                        <label for="sort" class="text-xs font-semibold text-[#525252]">Ordenar por:</label>
                        <select id="sort" name="sort" onchange="this.form.submit()" class="h-10 px-3 text-sm border-2 border-[#0A0A0A] rounded-[6px] bg-white font-medium">
                            <option value="most-relevant" @selected($sort === 'most-relevant')>Mais relevantes</option>
                            <option value="best-selling" @selected($sort === 'best-selling')>Mais vendidos</option>
                            <option value="title-ascending" @selected($sort === 'title-ascending')>Nome A–Z</option>
                            <option value="title-descending" @selected($sort === 'title-descending')>Nome Z–A</option>
                            <option value="price-ascending" @selected($sort === 'price-ascending')>Preço: menor para maior</option>
                            <option value="price-descending" @selected($sort === 'price-descending')>Preço: maior para menor</option>
                            <option value="created-ascending" @selected($sort === 'created-ascending')>Mais antigos</option>
                            <option value="created-descending" @selected($sort === 'created-descending')>Mais recentes</option>
                        </select>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <div class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-10 text-center">
                        <p class="font-display font-bold text-lg text-[#0A0A0A]">Nenhum produto encontrado com os filtros selecionados.</p>
                        <a href="{{ route('collections.show', $slug) }}" class="inline-block mt-4 px-5 py-2.5 bg-[#0A0A0A] text-white font-display font-bold text-sm rounded-[6px]">
                            Ver todos os produtos
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-5">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
