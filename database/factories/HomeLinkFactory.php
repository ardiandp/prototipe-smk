<?php

namespace Database\Factories;

use App\Models\HomeLink;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomeLinkFactory extends Factory
{
    /** @extends Factory<HomeLink> */
    public function definition(): array
    {
        return [
            'type' => 'footer',
            'label' => fake()->words(2, true),
            'icon' => null,
            'url' => '#',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
