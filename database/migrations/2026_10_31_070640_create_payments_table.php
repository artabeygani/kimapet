
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('payment_number')->unique();

            // online, cash, card_to_card, bank_transfer, cod
            $table->string('method');

            // pending, successful, failed, refunded
            $table->string('status')->default('pending');

            $table->decimal('amount', 15, 2)->default(0);

            $table->string('gateway')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('reference_number')->nullable();

            $table->text('description')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('method');
            $table->index('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
