<?php

namespace Database\Factories;

use App\Models\SchoolProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolProfileFactory extends Factory
{
    /** @extends Factory<SchoolProfile> */
    public function definition(): array
    {
        return [
            'name' => 'SMK Negeri '.fake()->city(),
            'npsn' => fake()->unique()->numerify('########'),
            'address' => fake()->address(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->unique()->safeEmail(),
            'logo_path' => null,
        ];
    }
}
