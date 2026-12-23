<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassHomeroomAssignment;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassHomeroomAssignmentFactory extends Factory
{
    protected $model = ClassHomeroomAssignment::class;

    /** @extends Factory<ClassHomeroomAssignment> */
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'class_id' => SchoolClass::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'status' => 'active',
        ];
    }

    /** Indicate that the homeroom assignment is completed. */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'end_date' => now()->toDateString(),
            'status' => 'completed',
        ]);
    }

    /** Indicate that the homeroom assignment was cancelled. */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'end_date' => now()->toDateString(),
            'status' => 'cancelled',
        ]);
    }
}
