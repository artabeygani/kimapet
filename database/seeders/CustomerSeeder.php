<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::updateOrCreate(
            [
                'mobile' => '09000000000',
            ],
            [
                'name' => 'مشتری تستی پینوپت',
                'email' => 'test@pinopet.local',
                'mobile_verified_at' => now(),
                'status' => 'active',
                'last_login_at' => null,
            ]
        );
    }
}
