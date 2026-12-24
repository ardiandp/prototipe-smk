<?php

namespace Database\Factories;

use App\Models\PeriodSlot;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<PeriodSlot>
 */
class PeriodSlotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $periodNumber = $this->faker->unique()->numberBetween(1, 40);
        $start = Carbon::createFromTime(0, 0)->addMinutes(($periodNumber - 1) * 30);

        return [
            'period_number' => $periodNumber,
            'name' => 'Slot Pelajaran '.$periodNumber,
            'start_time' => $start->format('H:i'),
            'end_time' => $start->copy()->addMinutes(30)->format('H:i'),
            'slot_type' => 'lesson',
            'is_active' => true,
        ];
    }

    /** Indicate that the slot is a break. */
    public function breakSlot(): static
    {
        return $this->state(fn (array $attributes): array => [
            'slot_type' => 'break',
        ]);
    }

    /** Indicate that the slot is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
