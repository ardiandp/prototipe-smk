<?php

namespace Database\Factories;

use App\Models\EducationLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

class EducationLevelFactory extends Factory
{
    /** @extends Factory<EducationLevel> */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->numerify('T##'),
            'name' => fake()->words(2, true),
            'sort_order' => fake()->numberBetween(1, 12),
        ];
    }
}
