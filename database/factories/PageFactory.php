<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Page> */
class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'page_key' => Str::slug(fake()->unique()->words(2, true)),
            'title' => fake()->sentence(4),
            'content' => ['body' => fake()->paragraphs(2, true)],
            'is_published' => true,
        ];
    }
}
