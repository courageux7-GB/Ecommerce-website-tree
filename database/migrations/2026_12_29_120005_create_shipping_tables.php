<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->json('country_codes'); // e.g. ["PT"]
            $table->json('postal_code_prefixes')->nullable(); // optional allowlist
            $table->json('excluded_districts')->nullable(); // e.g. ["Açores", "Madeira"]
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->string('carrier_name', 120)->nullable();
            $table->string('estimated_delivery_label', 150)->nullable(); // e.g. "2 a 5 dias úteis"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_zone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shipping_method_id')->constrained()->cascadeOnDelete();
            $table->enum('calculation_type', ['flat', 'per_pallet', 'by_weight'])->default('flat');
            $table->decimal('min_value', 10, 3)->default(0);
            $table->decimal('max_value', 10, 3)->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('free_shipping_threshold', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['shipping_zone_id', 'shipping_method_id', 'is_active'], 'shipping_rates_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
        Schema::dropIfExists('shipping_methods');
        Schema::dropIfExists('shipping_zones');
    }
};
