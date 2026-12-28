<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Program>
 */
class ProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(1000, 9999),
            'degree_level' => fake()->randomElement(['S2', 'S3']),
            'description' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'image' => null,
            'status' => 'published',
            'duration' => '4 Semester',
            'graduate_title' => fake()->randomElement(['Magister', 'Doktor']),
            'objectives' => ['Menguasai metodologi riset.'],
            'graduate_profiles' => [['title' => 'Peneliti & Akademisi', 'text' => 'Berperan di lembaga riset.']],
            'curriculum' => [['semester' => 'Semester 1', 'focus' => 'Landasan Teori', 'sks' => '12 SKS']],
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'draft']);
    }
}
