<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StudyProgram> */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        $name = 'Pendidikan '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => 'S1',
            'faculty' => 'Fakultas '.fake()->word(),
            'description' => fake()->paragraph(),
            'accreditation' => fake()->randomElement(['Unggul', 'A', 'B']),
            'image_path' => null,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_published' => true,
        ];
    }
}
