<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'title' => fake()->sentence(3),
            'body' => fake()->paragraphs(3, true),
            'image' => 'images/hero_banua_river.jpg',
        ];
    }

    public function sambutan(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_SAMBUTAN,
            'title' => 'Sambutan Direktur',
            'image' => 'images/director_portrait.jpg',
        ]);
    }

    public function visiMisi(): static
    {
        return $this->state(fn (array $attributes) => [
            'key' => Page::KEY_VISI_MISI,
            'title' => 'Visi & Misi',
            'image' => null,
        ]);
    }
}
