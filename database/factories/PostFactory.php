<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(6),
            'type' => Post::TYPE_BERITA,
            'category' => fake()->randomElement(['Akademik', 'Kampus', 'Prestasi Mahasiswa', 'Kegiatan Kampus']),
            'author' => 'Redaksi Humas',
            'excerpt' => fake()->sentence(16),
            'body' => fake()->paragraphs(3, true),
            'image' => 'images/hero_banua_river.jpg',
            'image_alt' => fake()->sentence(5),
            'image_caption' => fake()->sentence(8),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}
