<?php

namespace Database\Factories;

use App\Models\PeriodSlot;
use App\Models\Teacher;
use App\Models\TeacherAvailability;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherAvailability>
 */
class TeacherAvailabilityFactory extends Factory
{
    /** @var class-string<TeacherAvailability> */
    protected $model = TeacherAvailability::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'day_of_week' => fake()->numberBetween(1, 5),
            'period_slot_id' => PeriodSlot::factory(),
            'is_available' => true,
            'reason' => null,
        ];
    }

    /** Indicate that the teacher is available for the slot. */
    public function available(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_available' => true,
            'reason' => null,
        ]);
    }

    /** Indicate that the teacher is unavailable for the slot. */
    public function unavailable(?string $reason = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_available' => false,
            'reason' => $reason ?? fake()->sentence(3),
        ]);
    }
}
