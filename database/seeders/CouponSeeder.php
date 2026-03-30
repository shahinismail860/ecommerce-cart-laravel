<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::insert([
            [
                'code' => 'FLAT500',
                'type' => 'flat',
                'value' => 500.00,
                'min_cart_total' => 2000.00,
                'max_discount' => null,
                'is_active' => true,
                'expires_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'SAVE10',
                'type' => 'percentage',
                'value' => 10.00,
                'min_cart_total' => null,
                'max_discount' => 5000.00, // Capped at 5000
                'is_active' => true,
                'expires_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'EXPIRED20',
                'type' => 'percentage',
                'value' => 20.00,
                'min_cart_total' => 1000.00,
                'max_discount' => null,
                'is_active' => true,
                'expires_at' => now()->subDay(), // Already expired
                'created_at' => now(),
                'updated_at' => now()
            ],
             [
                'code' => 'FLAT100',
                'type' => 'flat',
                'value' => 100.00,
                'min_cart_total' => null,
                'max_discount' => null,
                'is_active' => true,
                'expires_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
