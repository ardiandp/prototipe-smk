<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassEnrollmentFactory extends Factory
{
    protected $model = ClassEnrollment::class;

    /** @extends Factory<ClassEnrollment> */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => null,
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'status' => 'active',
            'notes' => null,
        ];
    }

    /** Indicate that the enrollment is completed. */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'end_date' => now()->toDateString(),
            'status' => 'completed',
        ]);
    }

    /** Indicate that the enrollment was transferred. */
    public function transferred(): static
    {
        return $this->state(fn (array $attributes): array => [
            'end_date' => now()->toDateString(),
            'status' => 'transferred',
        ]);
    }

    /** Indicate that the enrollment was cancelled. */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'end_date' => now()->toDateString(),
            'status' => 'cancelled',
        ]);
    }
}
