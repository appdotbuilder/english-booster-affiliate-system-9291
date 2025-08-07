<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MarketingMaterial>
 */
class MarketingMaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['banner', 'video', 'caption', 'poster', 'brochure', 'social_media'];
        $type = fake()->randomElement($types);
        
        $dimensions = [
            'banner' => ['1200x400', '800x600', '1000x500'],
            'video' => ['1920x1080', '1280x720'],
            'poster' => ['A3', 'A4', 'A5'],
            'brochure' => ['Tri-fold A4', 'Bi-fold A4', 'Single A4'],
            'social_media' => ['1080x1080', '1080x1920', '1200x630'],
            'caption' => [null]
        ];
        
        return [
            'title' => fake()->words(3, true) . ' ' . ucfirst($type),
            'description' => fake()->sentence(8),
            'type' => $type,
            'file_path' => in_array($type, ['caption']) ? null : 'materials/' . fake()->uuid() . '.jpg',
            'content' => in_array($type, ['caption', 'social_media']) ? fake()->paragraph(5) : null,
            'dimensions' => fake()->randomElement($dimensions[$type]),
            'tags' => fake()->randomElements(['general', 'toefl', 'kids', 'online', 'offline', 'promotion', 'instagram', 'facebook'], fake()->numberBetween(1, 4)),
            'is_featured' => fake()->boolean(30),
            'is_active' => fake()->boolean(95),
            'download_count' => fake()->numberBetween(0, 500),
        ];
    }
}