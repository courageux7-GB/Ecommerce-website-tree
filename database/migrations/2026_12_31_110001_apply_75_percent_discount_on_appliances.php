<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const APPLIANCE_CATEGORY_SLUGS = [
        'salamandras',
        'salamandras-a-lenha',
        'salamandras-a-pellets',
        'salamandras-hidro',
        'caldeiras-a-pellets',
    ];

    public function up(): void
    {
        $categoryIds = DB::table('categories')
            ->whereIn('slug', self::APPLIANCE_CATEGORY_SLUGS)
            ->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            $productIds = DB::table('products')
                ->whereIn('category_id', $categoryIds)
                ->pluck('id');

            if ($productIds->isNotEmpty()) {
                DB::table('product_variants')
                    ->whereIn('product_id', $productIds)
                    ->update([
                        'compare_at_price' => DB::raw('COALESCE(compare_at_price, price)'),
                        'price' => DB::raw('ROUND(COALESCE(compare_at_price, price) * 0.25, 2)'),
                    ]);
            }
        }

        DB::table('banners')
            ->where('placement', 'home_promo_bottom')
            ->update(['highlight_price' => 307.50]);
    }

    public function down(): void
    {
        $categoryIds = DB::table('categories')
            ->whereIn('slug', self::APPLIANCE_CATEGORY_SLUGS)
            ->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            $productIds = DB::table('products')
                ->whereIn('category_id', $categoryIds)
                ->pluck('id');

            if ($productIds->isNotEmpty()) {
                DB::table('product_variants')
                    ->whereIn('product_id', $productIds)
                    ->whereNotNull('compare_at_price')
                    ->update([
                        'price' => DB::raw('ROUND(compare_at_price - 95.30, 2)'),
                    ]);
            }
        }

        DB::table('banners')
            ->where('placement', 'home_promo_bottom')
            ->update(['highlight_price' => 1134.70]);
    }
};
