<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    /** @extends Factory<Department> */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('DEP-###'),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'status' => true,
        ];
    }

    /** Indicate that the department is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => false,
        ]);
    }
}
