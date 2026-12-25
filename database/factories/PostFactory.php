<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'type' => fake()->randomElement(['Berita', 'Pengumuman']),
            'author_name' => fake()->name(),
            'excerpt' => fake()->paragraph(),
            'body' => fake()->paragraphs(4, true),
            'image_path' => null,
            'published_at' => now(),
            'is_published' => true,
        ];
    }
}
