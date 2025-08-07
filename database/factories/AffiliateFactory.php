<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Affiliate>
 */
class AffiliateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();
        
        return [
            'affiliate_code' => 'AFF' . strtoupper(substr(hash('sha256', $email . time()), 0, 8)),
            'name' => fake()->name(),
            'email' => $email,
            'phone' => fake()->phoneNumber(),
            'whatsapp' => fake()->phoneNumber(),
            'instagram' => '@' . fake()->userName(),
            'city' => fake()->city(),
            'address' => fake()->address(),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'approval_type' => fake()->randomElement(['manual', 'automatic']),
            'performance_tier' => fake()->randomElement(['bronze', 'silver', 'gold', 'platinum']),
            'total_earnings' => fake()->randomFloat(2, 0, 10000000),
            'pending_earnings' => fake()->randomFloat(2, 0, 1000000),
            'paid_earnings' => fake()->randomFloat(2, 0, 9000000),
            'total_clicks' => fake()->numberBetween(0, 10000),
            'total_conversions' => fake()->numberBetween(0, 500),
            'conversion_rate' => fake()->randomFloat(2, 0, 25),
            'bank_name' => fake()->randomElement(['BCA', 'BRI', 'BNI', 'Mandiri', 'CIMB Niaga']),
            'bank_account_number' => fake()->numerify('##########'),
            'bank_account_name' => fake()->name(),
            'ewallet_type' => fake()->randomElement(['GoPay', 'OVO', 'DANA', 'ShopeePay']),
            'ewallet_number' => fake()->phoneNumber(),
            'approved_at' => fake()->boolean(70) ? fake()->dateTimeBetween('-6 months', 'now') : null,
        ];
    }
}