<?php

namespace Database\Factories;

use App\Models\HomeProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomeProgramFactory extends Factory
{
    /** @extends Factory<HomeProgram> */
    public function definition(): array
    {
        return [
            'icon' => 'fas fa-graduation-cap',
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(5),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
