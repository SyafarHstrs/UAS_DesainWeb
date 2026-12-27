<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'setting_group' => 'general',
            'setting_key' => 'key_' . fake()->unique()->word(),
            'value' => fake()->word(),
        ];
    }
}
