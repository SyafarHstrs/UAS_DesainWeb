<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seminar>
 */
class SeminarFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
            'category' => 'Kolokium Riset',
            'speaker' => 'Tim Akademik Arunika Pascasarjana',
            'degree_level' => fake()->randomElement(['S2', 'S3', 'S2 & S3']),
            'event_date' => now()->addDays(7)->toDateString(),
            'event_time' => '09:00:00',
            'event_end_time' => '12:00:00',
            'location' => 'Auditorium Utama Arunika',
            'registration_url' => null,
            'status' => 'published',
            'created_by' => User::factory(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'draft']);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'archived']);
    }
}
