<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('converted_order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('customer_name', 180);
            $table->string('company_name')->nullable();
            $table->string('nif', 20)->nullable();
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('delivery_postal_code', 20)->nullable();
            $table->string('delivery_city', 120)->nullable();
            $table->text('message');
            $table->string('status', 40)->default('new')->index(); // new, in_progress, replied, accepted, rejected, expired
            $table->decimal('quoted_total', 10, 2)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('variant_label', 150)->nullable();
            $table->string('sku', 80)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('requested_unit_price', 10, 2)->nullable();
            $table->decimal('proposed_unit_price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quotes');
    }
};
