<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<TeachingMaterial> */
class TeachingMaterialFactory extends Factory
{
    protected $model = TeachingMaterial::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);
        $fileType = fake()->randomElement(['PDF', 'DOCX', 'PPTX']);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['RPS', 'Modul', 'Bahan Tayang', 'Lembar Kerja']),
            'study_program_id' => StudyProgram::factory(),
            'author_name' => fake()->name(),
            'description' => fake()->paragraphs(2, true),
            'file_path' => 'teaching-materials/'.Str::uuid().'.'.Str::lower($fileType),
            'file_size' => fake()->numberBetween(50_000, 8_000_000),
            'file_type' => $fileType,
            'cover_path' => null,
            'download_count' => 0,
            'is_published' => true,
        ];
    }
}
