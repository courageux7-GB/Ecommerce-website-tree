@extends('layouts.admin')

@section('title', $product->exists ? 'Editar produto' : 'Novo produto')
@section('heading', $product->exists ? 'Editar: ' . $product->name : 'Criar novo produto')

@section('content')
    <div class="space-y-8 max-w-4xl">
        <form
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4"
        >
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Nome *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Categoria *</label>
                    <select name="category_id" required class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px] bg-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Marca</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-1">Badge (ex: PALETE · 800 KG)</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $product->badge_text) }}" class="w-full h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-1">Descrição curta</label>
                <textarea name="short_description" rows="2" class="w-full p-3 text-sm border border-[#D4D4D4] rounded-[6px]">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-1">Descrição completa</label>
                <textarea name="description" rows="4" class="w-full p-3 text-sm border border-[#D4D4D4] rounded-[6px]">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-1">Imagem principal (opcional — JPG/PNG/WebP)</label>
                <div class="flex items-center gap-4">
                    @if ($product->exists && $product->images->first())
                        @php
                            $rawPath = $product->images->first()->path;
                            $previewSrc = str_starts_with($rawPath, 'images/') ? asset($rawPath) : asset('storage/' . $rawPath);
                        @endphp
                        <img src="{{ $previewSrc }}" alt="{{ $product->name }}" class="w-16 h-16 object-contain border border-[#D4D4D4] rounded bg-white p-1 shrink-0">
                    @endif
                    <input type="file" name="image" accept="image/*" class="block w-full text-xs text-[#525252] file:mr-3 file:py-2 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-[#F3F3F3] file:text-[#0A0A0A] hover:file:bg-[#E5E5E5]">
                </div>
            </div>

            <div class="flex flex-wrap gap-6 text-sm pt-2">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Ativo na loja &amp; GMC</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Destaque</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $product->is_bestseller))> Mais vendido</label>
            </div>

            @if (! $product->exists)
                <div class="border-t border-[#E5E5E5] pt-4 space-y-3">
                    <h2 class="font-display font-extrabold text-sm uppercase">Variante inicial</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <input type="text" name="sku" required placeholder="SKU *" value="{{ old('sku') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        <input type="text" name="variant_label" required placeholder="Etiqueta (ex: 1 palete) *" value="{{ old('variant_label', '1 palete') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        <input type="number" step="0.01" name="price" required placeholder="Preço € *" value="{{ old('price') }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                        <input type="number" name="stock_quantity" required placeholder="Stock *" value="{{ old('stock_quantity', 10) }}" class="h-10 px-3 text-sm border border-[#D4D4D4] rounded-[6px]">
                    </div>
                </div>
            @endif

            <div class="pt-2 flex items-center justify-between gap-4">
                <button type="submit" class="px-6 py-3 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-xs uppercase rounded-[6px] cursor-pointer">
                    Guardar produto
                </button>
            </div>
        </form>

        @if ($product->exists)
            <div class="flex justify-end -mt-4">
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Arquivar este produto da loja?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 border border-red-600 text-red-700 hover:bg-red-600 hover:text-white font-bold text-xs uppercase rounded-[6px] transition cursor-pointer">
                        Arquivar produto
                    </button>
                </form>
            </div>
        @endif

        @if ($product->exists)
            <section class="bg-white border-2 border-[#0A0A0A] rounded-[8px] p-6 space-y-4">
                <h2 class="font-display font-black text-lg text-[#0A0A0A]">Variantes, Preços &amp; Ajuste de Stock</h2>
                @foreach ($product->variants as $variant)
                    <form action="{{ route('admin.variants.update', $variant) }}" method="POST" class="p-4 bg-[#F5F5F5] border border-[#D4D4D4] rounded-[6px] space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-mono font-bold text-[#0A0A0A]">SKU: {{ $variant->sku }}</span>
                            <span>Stock atual: <strong class="text-base">{{ $variant->stock_quantity }}</strong></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                            <input type="text" name="label" value="{{ $variant->label }}" required class="h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded">
                            <input type="number" step="0.01" name="price" value="{{ $variant->price }}" required class="h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded" title="Preço €">
                            <input type="number" step="0.001" name="weight_kg" value="{{ $variant->weight_kg }}" required class="h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded" title="Peso kg">
                            <input type="number" name="stock_delta" value="0" placeholder="+/- stock" class="h-9 px-2.5 text-sm bg-white border border-[#D4D4D4] rounded" title="Ajuste de stock (+/-)">
                            <button type="submit" class="h-9 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-bold text-xs uppercase rounded cursor-pointer">Atualizar</button>
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs">
                            <input type="checkbox" name="is_active" value="1" @checked($variant->is_active)> Variante ativa
                        </label>
                    </form>
                @endforeach
            </section>
        @endif
    </div>
@endsection
