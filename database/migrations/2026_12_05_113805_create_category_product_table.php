
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['product_id', 'category_id']);
            $table->index('category_id');
        });

        // انتقال دسته‌بندی اصلی محصولات قبلی به جدول واسط
        DB::table('products')
            ->whereNotNull('category_id')
            ->orderBy('id')
            ->chunkById(500, function ($products) {
                $now = now();

                $rows = $products->map(function ($product) use ($now) {
                    return [
                        'product_id' => $product->id,
                        'category_id' => $product->category_id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                })->all();

                if (!empty($rows)) {
                    DB::table('category_product')->insertOrIgnore($rows);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
