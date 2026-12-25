<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(4, true),
            'description' => fake()->paragraph(2),
            'image' => 'images/facility_hotel_lab.jpg',
        ];
    }
}
