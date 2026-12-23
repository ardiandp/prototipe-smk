<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    /** @extends Factory<Classroom> */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('RM-###'),
            'name' => fake()->words(2, true),
            'room_type' => fake()->randomElement(Classroom::ROOM_TYPES),
            'capacity' => fake()->numberBetween(20, 40),
            'location' => fake()->words(2, true),
            'status' => true,
        ];
    }

    /** Indicate that the classroom is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => false,
        ]);
    }
}
