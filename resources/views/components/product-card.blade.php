@props(['product'])

@php
    use App\Support\Format;

    $variants = $product->activeVariants;
    $defaultVariant = $variants->firstWhere('is_default', true) ?? $variants->first();
    $minPrice = $variants->min('price');
    $maxPrice = $variants->max('price');
    $hasMultiplePrices = $variants->count() > 1 && $minPrice !== $maxPrice;

    $categorySlug = $product->category?->slug ?? '';
    $fallbackImg = match (true) {
        str_contains($categorySlug, 'briquete') => asset('images/product-briquetes.svg'),
        str_contains($categorySlug, 'salamandra'), str_contains($categorySlug, 'caldeira') => asset('images/product-salamandra.svg'),
        default => asset('images/product-lenha.svg'),
    };
    $imgSrc = $fallbackImg;
    if ($product->primaryImage) {
        $rawPath = $product->primaryImage->path;
        $imgSrc = str_starts_with($rawPath, 'images/') ? asset($rawPath) : asset('storage/' . $rawPath);
    }
    $inStock = $variants->sum('stock_quantity') > 0;
@endphp

<article class="bg-white border-2 border-[#0A0A0A] rounded-[8px] flex flex-col justify-between overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="p-2.5 sm:p-4 flex flex-col flex-1">
        @if ($product->badge_text)
            <div class="hidden sm:block mb-2">
                <span class="inline-block bg-[#F3F3F3] text-[#0A0A0A] font-display font-extrabold text-[11px] uppercase tracking-wider px-2.5 py-1 rounded-[4px]">
                    {{ $product->badge_text }}
                </span>
            </div>
        @endif

        <a href="{{ route('products.show', $product->slug) }}" class="block mb-2.5 sm:mb-3 bg-white sm:bg-[#F3F3F3] rounded-[6px] overflow-hidden aspect-square sm:aspect-[4/3] flex items-center justify-center">
            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-1 sm:p-2">
        </a>

        <a href="{{ route('products.show', $product->slug) }}" class="font-heading font-semibold text-[#0A0A0A] text-[13px] sm:text-[15px] leading-snug hover:text-[#DC2626] transition line-clamp-3 sm:line-clamp-2 mb-1.5">
            {{ $product->name }}
        </a>

        @if ($product->short_description)
            <p class="hidden sm:block text-xs text-neutral-600 line-clamp-2 mb-3">{{ $product->short_description }}</p>
        @endif

        <div class="mt-auto pt-1.5 sm:pt-2">
            @if ($hasMultiplePrices)
                <span class="block text-[10px] sm:text-[11px] uppercase font-bold text-neutral-500">desde</span>
                <p class="font-display font-black text-[22px] sm:text-[28px] leading-none text-[#DC2626]">
                    {{ Format::eur($minPrice) }}
                </p>
            @elseif ($defaultVariant)
                <p class="font-display font-black text-[22px] sm:text-[28px] leading-none text-[#DC2626]">
                    {{ Format::eur($defaultVariant->price) }}
                </p>
            @endif
        </div>
    </div>

    <div class="px-2.5 pb-2.5 sm:px-4 sm:pb-4">
        @if (! $inStock)
            <span class="block w-full text-center py-2.5 sm:py-3 px-2 bg-[#E5E5E5] text-neutral-600 font-display font-extrabold text-[11px] sm:text-sm uppercase leading-tight rounded-[6px]">
                Esgotado
            </span>
        @elseif ($variants->count() > 1)
            <a href="{{ route('products.show', $product->slug) }}" class="block w-full text-center py-2.5 sm:py-3 px-2 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-[11px] sm:text-sm uppercase leading-tight rounded-[6px] transition">
                Ver opções
            </a>
        @elseif ($defaultVariant)
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="variant_id" value="{{ $defaultVariant->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="w-full py-2.5 sm:py-3 px-2 bg-[#0A0A0A] hover:bg-[#DC2626] text-white font-display font-extrabold text-[11px] sm:text-sm uppercase leading-tight tracking-wide rounded-[6px] transition cursor-pointer">
                    Adicionar ao carrinho
                </button>
            </form>
        @endif
    </div>
</article>
