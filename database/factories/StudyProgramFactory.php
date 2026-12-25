<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'level' => fake()->randomElement(['Sarjana Terapan (D4)', 'Diploma Tiga (D3)']),
            'description' => fake()->paragraph(2),
            'image' => 'images/paket_loksado.jpg',
        ];
    }
}
