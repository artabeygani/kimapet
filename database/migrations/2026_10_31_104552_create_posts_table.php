
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            $table->string('title', 255);
            $table->string('slug', 255)->unique();

            $table->string('excerpt', 500)->nullable();
            $table->longText('content');

            $table->string('featured_image')->nullable();
            $table->string('image_alt')->nullable();

            $table->string('status')->default('draft');
            // draft | published | scheduled

            $table->boolean('is_featured')->default(false);

            $table->timestamp('published_at')->nullable();

            $table->string('author_name', 150)->nullable();

            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('focus_keyword', 255)->nullable();

            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
