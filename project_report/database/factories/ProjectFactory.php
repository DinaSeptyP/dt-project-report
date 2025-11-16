<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => \App\Models\User::inRandomOrder()->first()->id,
            'name' => fake()->sentence(3),
            'department' => fake()->randomElement(['IT', 'HRD', 'Marketing', 'Finance']),
            'status' => fake()->randomElement(['in_progress', 'released']),
            'last_update' => now(),
        ];
    }
}
