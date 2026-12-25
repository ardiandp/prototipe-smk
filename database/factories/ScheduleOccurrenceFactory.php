<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\ScheduleOccurrence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduleOccurrence>
 */
class ScheduleOccurrenceFactory extends Factory
{
    /** @var class-string<ScheduleOccurrence> */
    protected $model = ScheduleOccurrence::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_id' => Schedule::factory(),
            'session_date' => now()->toDateString(),
            'start_at' => '07:45:00',
            'end_at' => '08:25:00',
            'teacher_id' => fn (array $attributes): int => (int) Schedule::query()
                ->findOrFail($attributes['schedule_id'])
                ->teacher_id,
            'class_id' => fn (array $attributes): int => (int) Schedule::query()
                ->findOrFail($attributes['schedule_id'])
                ->class_id,
            'subject_id' => fn (array $attributes): int => (int) Schedule::query()
                ->findOrFail($attributes['schedule_id'])
                ->subject_id,
            'classroom_id' => fn (array $attributes): int => (int) Schedule::query()
                ->findOrFail($attributes['schedule_id'])
                ->classroom_id,
            'status' => 'scheduled',
            'cancellation_reason' => null,
        ];
    }

    /** Indicate that the occurrence has been cancelled with a reason. */
    public function cancelled(string $reason = 'Kegiatan sekolah dibatalkan.'): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);
    }

    /** Indicate that the occurrence has been completed. */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'completed',
        ]);
    }
}
