<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\Shipping\ShippingCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly ShippingCalculatorService $shippingCalculator,
    ) {}

    public function collections(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('front.collections', compact('categories'));
    }

    public function category(Request $request, string $slug = 'all'): View
    {
        $category = null;
        $query = Product::query()
            ->with(['activeVariants', 'primaryImage', 'category'])
            ->where('is_active', true);

        if ($slug !== 'all') {
            $category = Category::query()
                ->with('children')
                ->where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();

            $categoryIds = collect([$category->id])->merge($category->children->pluck('id'));
            $query->whereIn('category_id', $categoryIds);
        }

        // Availability filter
        if ($request->boolean('in_stock')) {
            $query->whereHas('activeVariants', fn ($q) => $q->where('stock_quantity', '>', 0));
        }

        // Price range filter
        if ($request->filled('price_min')) {
            $min = (float) $request->input('price_min');
            $query->whereHas('activeVariants', fn ($q) => $q->where('price', '>=', $min));
        }

        if ($request->filled('price_max')) {
            $max = (float) $request->input('price_max');
            $query->whereHas('activeVariants', fn ($q) => $q->where('price', '<=', $max));
        }

        // Sorting (matching lobolenha.pt 8 sort options)
        $sort = $request->input('sort', 'best-selling');
        match ($sort) {
            'title-ascending' => $query->orderBy('name', 'asc'),
            'title-descending' => $query->orderBy('name', 'desc'),
            'price-ascending' => $query->withMin('activeVariants', 'price')->orderBy('active_variants_min_price', 'asc'),
            'price-descending' => $query->withMin('activeVariants', 'price')->orderBy('active_variants_min_price', 'desc'),
            'created-ascending' => $query->orderBy('created_at', 'asc'),
            'created-descending' => $query->orderBy('created_at', 'desc'),
            'most-relevant' => $query->orderByDesc('is_featured')->orderBy('sort_order'),
            default => $query->orderByDesc('is_bestseller')->orderBy('sort_order'),
        };

        $products = $query->paginate(24)->withQueryString();

        $sidebarCategories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $defaultShippingPrice = $this->shippingCalculator->defaultFlatShippingPrice();

        return view('front.category', compact(
            'category',
            'slug',
            'products',
            'sidebarCategories',
            'sort',
            'defaultShippingPrice',
        ));
    }

    public function search(Request $request): View
    {
        $term = trim((string) $request->input('q', ''));
        $products = collect();

        if ($term !== '') {
            $products = Product::query()
                ->with(['activeVariants', 'primaryImage', 'category'])
                ->where('is_active', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('short_description', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhereHas('variants', fn ($vq) => $vq->where('sku', 'like', "%{$term}%"));
                })
                ->orderByDesc('is_bestseller')
                ->paginate(24)
                ->withQueryString();
        }

        $suggestedCategories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('front.search', compact('term', 'products', 'suggestedCategories'));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with([
                'category.parent',
                'activeVariants.attributeValues.attribute',
                'images',
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $defaultVariant = $product->activeVariants->firstWhere('is_default', true)
            ?? $product->activeVariants->first();

        $relatedProducts = Product::query()
            ->with(['activeVariants', 'primaryImage'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        $defaultShippingPrice = $this->shippingCalculator->defaultFlatShippingPrice();

        return view('front.product', compact(
            'product',
            'defaultVariant',
            'relatedProducts',
            'defaultShippingPrice',
        ));
    }
}
