<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 200);
            $table->string('slug', 220)->unique();

            $table->enum('type', ['simple', 'variable'])
                ->default('simple');

            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();

            $table->enum('status', ['draft', 'active', 'archived'])
                ->default('draft');

            $table->boolean('is_featured')->default(false);

            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('canonical_url')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['status', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};