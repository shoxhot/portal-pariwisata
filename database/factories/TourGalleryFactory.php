<?php

namespace Database\Factories;

use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TourGallery>
 */
class TourGalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tour_package_id' => TourPackage::factory(),
            'image' => 'images/paket_loksado.jpg',
            'caption' => fake()->sentence(8),
        ];
    }
}
