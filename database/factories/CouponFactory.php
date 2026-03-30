<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['flat', 'percentage']);
        
        return [
            'code' => strtoupper(fake()->unique()->lexify('??????')) . fake()->numberBetween(10, 99),
            'type' => $type,
            'value' => $type === 'flat' ? fake()->randomFloat(2, 50, 500) : fake()->numberBetween(5, 50),
            'min_cart_total' => fake()->optional(0.5)->randomFloat(2, 500, 2000), // 50% chance of minimum cart total
            'max_discount' => $type === 'percentage' ? fake()->optional(0.7)->randomFloat(2, 100, 1000) : null,
            'is_active' => true,
            'expires_at' => fake()->optional(0.2)->dateTimeBetween('now', '+1 year'), // 20% chance of expiring
        ];
    }
}
