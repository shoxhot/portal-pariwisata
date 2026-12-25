<?php

namespace Database\Factories;

use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TourPackage>
 */
class TourPackageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(5),
            'destination' => fake()->city(),
            'duration_days' => fake()->numberBetween(1, 5),
            'price' => fake()->numberBetween(500000, 3500000),
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(3, true),
            'cover_image' => 'images/paket_loksado.jpg',
            'cover_alt' => fake()->sentence(5),
            'academic_companion' => 'Lab. Ekowisata & Pemanduan',
            'is_published' => true,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function draft(): static
    {
        return $this->unpublished();
    }
}
