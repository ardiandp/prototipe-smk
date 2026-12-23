<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    /** @extends Factory<Subject> */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('MP-###'),
            'name' => fake()->words(3, true),
            'subject_group' => fake()->randomElement([
                'Muatan Nasional',
                'Muatan Kewilayahan',
                'Muatan Peminatan Kejuruan',
                'Muatan Lokal',
            ]),
            'description' => fake()->sentence(),
            'status' => true,
        ];
    }

    /** Indicate that the subject is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => false,
        ]);
    }
}
