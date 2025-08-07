<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AffiliateProgram>
 */
class AffiliateProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['online', 'offline', 'group', 'branch'];
        $type = fake()->randomElement($types);
        
        $categories = [
            'online' => ['Kids', 'Teen', 'TOEFL', 'Easy Peasy', 'Private', 'General English', 'Speaking Booster', 'Grammar Booster'],
            'offline' => ['2 weeks', '1 month', '2 months', '3 months', 'TOEFL', 'RPL', 'Kapal Pesiar'],
            'group' => ['English Trip', 'Special English Day', 'Tutor Visit'],
            'branch' => ['Cilukba', 'Hompimpa', 'Hip Hip Hurray', 'Insight Out']
        ];
        
        $branches = ['Kediri', 'Malang', 'Sidoarjo', 'Nganjuk'];
        
        $category = fake()->randomElement($categories[$type]);
        $branch = in_array($type, ['offline', 'branch']) ? fake()->randomElement($branches) : null;
        
        return [
            'name' => $category . ' Program' . ($branch ? ' - ' . $branch : ''),
            'type' => $type,
            'category' => $category,
            'branch' => $branch,
            'base_price' => fake()->randomFloat(2, 400000, 8000000),
            'commission_rate' => fake()->randomFloat(2, 10, 25),
            'description' => fake()->sentence(10),
            'is_active' => fake()->boolean(90),
        ];
    }
}