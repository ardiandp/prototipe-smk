<?php

namespace Database\Factories;

use App\Models\Competency;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompetencyFactory extends Factory
{
    /** @extends Factory<Competency> */
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'code' => fake()->unique()->bothify('KOM-###'),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'status' => true,
        ];
    }

    /** Indicate that the competency is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => false,
        ]);
    }
}
