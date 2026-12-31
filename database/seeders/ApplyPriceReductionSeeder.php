<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApplyPriceReductionSeeder extends Seeder
{
    private const APPLIANCE_CATEGORY_SLUGS = [
        'salamandras',
        'salamandras-a-lenha',
        'salamandras-a-pellets',
        'salamandras-hidro',
        'caldeiras-a-pellets',
    ];

    public function run(): void
    {
        $applianceCategoryIds = DB::table('categories')
            ->whereIn('slug', self::APPLIANCE_CATEGORY_SLUGS)
            ->pluck('id');

        $applianceProductIds = $applianceCategoryIds->isNotEmpty()
            ? DB::table('products')->whereIn('category_id', $applianceCategoryIds)->pluck('id')
            : collect();

        // 1. Appliances (Salamandras & Caldeiras): -75% off initial price (1/4 remaining)
        if ($applianceProductIds->isNotEmpty()) {
            DB::table('product_variants')
                ->whereIn('product_id', $applianceProductIds)
                ->update([
                    'compare_at_price' => DB::raw('COALESCE(compare_at_price, price)'),
                    'price' => DB::raw('ROUND(COALESCE(compare_at_price, price) * 0.25, 2)'),
                ]);
        }

        // 2. All other products (> 95.30 EUR): -95.30 EUR off initial price
        DB::table('product_variants')
            ->when($applianceProductIds->isNotEmpty(), fn ($q) => $q->whereNotIn('product_id', $applianceProductIds))
            ->whereNull('compare_at_price')
            ->where('price', '>', 95.30)
            ->update([
                'compare_at_price' => DB::raw('price'),
                'price' => DB::raw('ROUND(price - 95.30, 2)'),
            ]);
    }
}
