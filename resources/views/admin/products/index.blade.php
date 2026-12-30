@extends('layouts.admin')

@php use App\Support\Format; @endphp

@section('title', 'Produtos & Stocks')
@section('heading', 'Catálogo — Produtos & Stocks')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar nome ou SKU..." class="h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
            <select name="category_id" class="h-10 px-3 text-sm bg-white border border-[#D4D4D4] rounded-[6px]">
                <option value="">Todas as categorias</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="h-10 px-4 bg-[#0A0A0A] text-white font-bold text-xs uppercase rounded-[6px] cursor-pointer">Filtrar</button>
        </form>

        @can('products.manage')
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-display font-extrabold text-xs uppercase rounded-[6px]">
                Novo produto
            </a>
        @endcan
    </div>

    <div class="bg-white border-2 border-[#0A0A0A] rounded-[8px] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#F3F3F3] border-b border-[#D4D4D4] text-xs uppercase text-left">
                <tr>
                    <th class="px-4 py-3">Produto</th>
                    <th class="px-4 py-3">Categoria</th>
                    <th class="px-4 py-3">Variantes / Preço</th>
                    <th class="px-4 py-3">Stock total</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5E5]">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-[#0A0A0A]">
                            {{ $product->name }}
                            <span class="block text-xs text-[#525252] font-normal">{{ $product->slug }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $product->category?->name }}</td>
                        <td class="px-4 py-3 text-xs">
                            {{ $product->variants->count() }} var. ·
                            <strong>{{ Format::eur($product->variants->min('price')) }}</strong>
                        </td>
                        <td class="px-4 py-3 font-mono font-bold">{{ $product->variants->sum('stock_quantity') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $product->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-200 text-neutral-600' }}">
                                {{ $product->is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-bold text-[#DC2626] hover:underline">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
