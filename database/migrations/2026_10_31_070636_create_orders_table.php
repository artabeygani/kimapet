
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            // منبع ثبت سفارش
            $table->string('source')->default('admin');

            // ارتباط آینده با جدول مشتریان
            $table->unsignedBigInteger('customer_id')->nullable();

            // اطلاعات مشتری در زمان ثبت سفارش
            $table->string('customer_name');
            $table->string('customer_mobile', 30);
            $table->string('customer_email')->nullable();

            // اطلاعات گیرنده
            $table->string('recipient_name')->nullable();
            $table->string('recipient_mobile', 30)->nullable();

            // آدرس ارسال
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('postal_code', 30)->nullable();

            // مبالغ سفارش
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('shipping_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // وضعیت سفارش
            $table->string('status')->default('pending');

            // وضعیت پرداخت
            $table->string('payment_status')->default('unpaid');

            // روش پرداخت
            $table->string('payment_method')->nullable();

            $table->string('coupon_code')->nullable();

            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->index('customer_mobile');
            $table->index('status');
            $table->index('payment_status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
