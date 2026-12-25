<?php

namespace Database\Factories;

use App\Models\HomeNews;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomeNewsFactory extends Factory
{
    /** @extends Factory<HomeNews> */
    public function definition(): array
    {
        return [
            'badge_label' => fake()->word(),
            'badge_color' => fake()->randomElement(HomeNews::COLORS),
            'icon' => 'fas fa-newspaper',
            'title' => fake()->sentence(4),
            'url' => '#',
            'published_date' => fake()->date(),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
