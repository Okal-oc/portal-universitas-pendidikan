<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HeroSlide> */
class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;

    public function definition(): array
    {
        return [
            'eyebrow' => fake()->words(3, true),
            'title' => fake()->sentence(8),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'primary_cta_label' => 'Jelajahi',
            'primary_cta_url' => '/',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
