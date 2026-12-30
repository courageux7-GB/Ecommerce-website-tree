@extends('layouts.front')

@section('title', 'Pesquisa — Mário & Félix')

@section('content')
    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 py-10">
        <h1 class="font-display font-black text-3xl text-[#0A0A0A] mb-4">Pesquisa</h1>

        <form action="{{ route('search') }}" method="GET" class="flex max-w-xl mb-8">
            <input type="search" name="q" value="{{ $term }}" placeholder="Pesquisar por produto, madeira ou referência SKU..." class="w-full h-11 px-4 border-2 border-[#0A0A0A] border-r-0 rounded-l-[6px] text-sm focus:outline-none">
            <button type="submit" class="h-11 px-6 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-sm uppercase rounded-r-[6px] border-2 border-[#0A0A0A] cursor-pointer">
                Pesquisar
            </button>
        </form>

        @if ($term !== '')
            <p class="text-sm text-[#525252] mb-6">
                Resultados para <strong class="text-[#0A0A0A]">« {{ $term }} »</strong> ({{ $products->total() }})
            </p>

            @if ($products->isEmpty())
                <div class="bg-[#F3F3F3] border-2 border-[#0A0A0A] rounded-[8px] p-8">
                    <p class="font-display font-bold text-lg text-[#0A0A0A] mb-3">Nenhum produto encontrado.</p>
                    <p class="text-sm text-[#0A0A0A] mb-5">Experimente explorar uma das nossas categorias principais:</p>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($suggestedCategories as $cat)
                            <a href="{{ route('collections.show', $cat->slug) }}" class="px-4 py-2 bg-white border-2 border-[#0A0A0A] rounded-[6px] font-display font-bold text-sm hover:bg-[#DC2626] transition">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        @else
            <p class="text-sm text-[#525252]">Introduza um termo ou SKU para pesquisar no catálogo.</p>
        @endif
    </div>
@endsection
