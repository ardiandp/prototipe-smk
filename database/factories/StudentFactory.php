<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    /** @extends Factory<Student> */
    public function definition(): array
    {
        $gender = fake()->randomElement(['L', 'P']);

        return [
            'nis' => fake()->unique()->numerify('#####'),
            'nisn' => fake()->unique()->numerify('##########'),
            'full_name' => fake()->name($gender === 'L' ? 'male' : 'female'),
            'gender' => $gender,
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-19 years', '-15 years')->format('Y-m-d'),
            'address' => fake()->address(),
            'phone' => fake()->numerify('08##########'),
            'admission_year' => (int) now()->format('Y'),
            'status' => 'active',
        ];
    }

    /** Indicate that the student is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'inactive',
        ]);
    }

    /** Indicate that the student has graduated. */
    public function graduated(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'graduated',
        ]);
    }

    /** Indicate that the student has transferred. */
    public function transferred(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'transferred',
        ]);
    }
}