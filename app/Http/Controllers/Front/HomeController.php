<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroBanner = Banner::query()
            ->where('placement', 'home_hero')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $promoTop = Banner::query()
            ->where('placement', 'home_promo_top')
            ->where('is_active', true)
            ->first();

        $promoBottom = Banner::query()
            ->where('placement', 'home_promo_bottom')
            ->where('is_active', true)
            ->first();

        $bestsellers = Product::query()
            ->with(['activeVariants', 'primaryImage', 'category'])
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $featuredCategories = Category::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $salamandrasIds = Category::query()
            ->where('slug', 'salamandras')
            ->orWhereHas('parent', fn ($q) => $q->where('slug', 'salamandras'))
            ->pluck('id');

        $salamandras = Product::query()
            ->with(['activeVariants', 'primaryImage', 'category'])
            ->where('is_active', true)
            ->whereIn('category_id', $salamandrasIds)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('front.home', compact(
            'heroBanner',
            'promoTop',
            'promoBottom',
            'bestsellers',
            'featuredCategories',
            'salamandras',
        ));
    }
}
