
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('customers', 'mobile')) {
                $table->string('mobile', 11)->unique();
            }

            if (!Schema::hasColumn('customers', 'email')) {
                $table->string('email')->nullable();
            }

            if (!Schema::hasColumn('customers', 'mobile_verified_at')) {
                $table->timestamp('mobile_verified_at')->nullable();
            }

            if (!Schema::hasColumn('customers', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active');
            }

            if (!Schema::hasColumn('customers', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // عمداً خالی است تا اطلاعات مشتریان حذف نشوند.
    }
};
