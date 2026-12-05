<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    /** @extends Factory<Teacher> */
    public function definition(): array
    {
        return [
            'employee_number' => fake()->unique()->numerify('PEG-#####'),
            'nuptk' => fake()->unique()->numerify('################'),
            'full_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->unique()->safeEmail(),
            'status' => 'active',
        ];
    }

    /** Indicate that the teacher is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'inactive',
        ]);
    }

    /** Indicate that the teacher has no employee number yet. */
    public function withoutEmployeeNumber(): static
    {
        return $this->state(fn (array $attributes): array => [
            'employee_number' => null,
        ]);
    }
}