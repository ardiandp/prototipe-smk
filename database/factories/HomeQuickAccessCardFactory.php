<?php

namespace Database\Factories;

use App\Models\HomeQuickAccessCard;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomeQuickAccessCardFactory extends Factory
{
    /** @extends Factory<HomeQuickAccessCard> */
    public function definition(): array
    {
        return [
            'icon' => 'fas fa-circle',
            'color' => fake()->randomElement(HomeQuickAccessCard::COLORS),
            'title' => fake()->words(2, true),
            'description' => fake()->sentence(4),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
