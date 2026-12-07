<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->string('name', 150)->nullable();

            $table->string('sku', 100)->nullable()->unique();

            // تمام قیمت‌ها بر اساس تومان هستند.
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('sale_price')->nullable();

            $table->unsignedInteger('stock')->default(0);

            // حداکثر تعداد قابل خرید در هر سفارش
            $table->unsignedInteger('purchase_limit')->nullable();

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);

            // ویژگی‌های تنوع مثل سایز، رنگ و وزن
            $table->json('attributes')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['product_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};