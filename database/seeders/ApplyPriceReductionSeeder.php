<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApplyPriceReductionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product_variants')
            ->whereNull('compare_at_price')
            ->where('price', '>', 95.30)
            ->update([
                'compare_at_price' => DB::raw('price'),
                'price' => DB::raw('ROUND(price - 95.30, 2)'),
            ]);
    }
}
