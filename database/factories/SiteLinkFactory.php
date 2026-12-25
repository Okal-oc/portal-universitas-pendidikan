<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SiteLink> */
class SiteLinkFactory extends Factory
{
    protected $model = SiteLink::class;

    public function definition(): array
    {
        return [
            'label' => fake()->sentence(3),
            'url' => fake()->url(),
            'group_name' => 'footer',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_published' => true,
        ];
    }
}
