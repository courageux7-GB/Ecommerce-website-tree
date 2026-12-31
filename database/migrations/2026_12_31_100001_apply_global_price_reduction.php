<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('product_variants')
            ->whereNull('compare_at_price')
            ->where('price', '>', 95.30)
            ->update([
                'compare_at_price' => DB::raw('price'),
                'price' => DB::raw('ROUND(price - 95.30, 2)'),
            ]);

        DB::table('banners')
            ->whereNotNull('highlight_price')
            ->where('highlight_price', '>', 95.30)
            ->update([
                'highlight_price' => DB::raw('ROUND(highlight_price - 95.30, 2)'),
            ]);
    }

    public function down(): void
    {
        DB::table('product_variants')
            ->whereNotNull('compare_at_price')
            ->update([
                'price' => DB::raw('compare_at_price'),
                'compare_at_price' => null,
            ]);

        DB::table('banners')
            ->whereNotNull('highlight_price')
            ->update([
                'highlight_price' => DB::raw('ROUND(highlight_price + 95.30, 2)'),
            ]);
    }
};
