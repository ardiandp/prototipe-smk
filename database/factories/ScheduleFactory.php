<?php

namespace Database\Factories;

use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleVersion;
use App\Models\TeacherAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /** @var class-string<Schedule> */
    protected $model = Schedule::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_version_id' => ScheduleVersion::factory(),
            'teacher_assignment_id' => function (array $attributes): int {
                $version = ScheduleVersion::query()
                    ->with('scheduleConfig')
                    ->findOrFail($attributes['schedule_version_id']);

                return TeacherAssignment::factory()->create([
                    'academic_year_id' => $version->scheduleConfig?->academic_year_id,
                    'semester_id' => $version->scheduleConfig?->semester_id,
                ])->id;
            },
            'class_id' => fn (array $attributes): int => (int) TeacherAssignment::query()
                ->findOrFail($attributes['teacher_assignment_id'])
                ->class_id,
            'teacher_id' => fn (array $attributes): int => (int) TeacherAssignment::query()
                ->findOrFail($attributes['teacher_assignment_id'])
                ->teacher_id,
            'subject_id' => fn (array $attributes): int => (int) TeacherAssignment::query()
                ->findOrFail($attributes['teacher_assignment_id'])
                ->subject_id,
            'classroom_id' => Classroom::factory(),
            'day_of_week' => 1,
            'start_period_slot_id' => PeriodSlot::factory(),
            'end_period_slot_id' => fn (array $attributes): int => (int) $attributes['start_period_slot_id'],
            'status' => 'draft',
        ];
    }

    /** Indicate that the schedule entry has been published. */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'published',
        ]);
    }

    /** Indicate that the schedule entry has been archived. */
    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'archived',
        ]);
    }
}
