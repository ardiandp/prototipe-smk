<?php

namespace Database\Factories;

use App\Models\SchoolDay;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolDay>
 */
class SchoolDayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dayOfWeek = $this->faker->unique()->numberBetween(1, 7);

        return [
            'day_of_week' => $dayOfWeek,
            'name' => SchoolDay::DAY_NAMES[$dayOfWeek],
            'is_active' => true,
            'sort_order' => $dayOfWeek,
        ];
    }

    /** Indicate that the school day is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
