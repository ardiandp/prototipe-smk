<?php

namespace Database\Factories;

use App\Models\ScheduleOccurrence;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAttendance>
 */
class StudentAttendanceFactory extends Factory
{
    /** @var class-string<StudentAttendance> */
    protected $model = StudentAttendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_occurrence_id' => ScheduleOccurrence::factory(),
            'student_id' => Student::factory(),
            'status' => 'present',
            'notes' => null,
            'recorded_by' => User::factory(),
            'submitted_at' => null,
            'corrected_at' => null,
        ];
    }

    /** Indicate that the attendance row has been submitted. */
    public function submitted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'submitted_at' => now(),
        ]);
    }

    /** Set the attendance status. */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
        ]);
    }
}
