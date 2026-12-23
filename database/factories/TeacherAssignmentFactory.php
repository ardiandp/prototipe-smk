<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherAssignmentFactory extends Factory
{
    protected $model = TeacherAssignment::class;

    /** @extends Factory<TeacherAssignment> */
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'subject_id' => Subject::factory(),
            'class_id' => SchoolClass::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => function (array $attributes): int {
                return Semester::factory()->create([
                    'academic_year_id' => $attributes['academic_year_id'],
                ])->id;
            },
            'allocated_hours' => fake()->numberBetween(2, 6),
            'status' => 'active',
        ];
    }

    /** Indicate that the assignment is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'inactive',
        ]);
    }
}
