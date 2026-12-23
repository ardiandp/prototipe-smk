<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Database\Seeder;

class ClassEnrollmentSeeder extends Seeder
{
    /** Seed deterministic student enrollments distributed across classes. */
    public function run(): void
    {
        $academicYear = AcademicYear::query()
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->first();

        if (! $academicYear) {
            return;
        }

        $semester = Semester::query()
            ->where('academic_year_id', $academicYear->id)
            ->orderByRaw("case when status = 'active' then 0 else 1 end")
            ->orderBy('start_date')
            ->first();

        $classes = SchoolClass::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $students = Student::query()
            ->where('status', 'active')
            ->orderBy('nis')
            ->get();

        if ($classes->isEmpty() || $students->isEmpty()) {
            return;
        }

        ClassEnrollment::query()->delete();

        foreach ($students as $index => $student) {
            $schoolClass = $classes[$index % $classes->count()];

            ClassEnrollment::query()->create([
                'student_id' => $student->id,
                'class_id' => $schoolClass->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester?->id,
                'start_date' => $semester?->start_date?->toDateString()
                    ?? $academicYear->start_date->toDateString(),
                'end_date' => null,
                'status' => 'active',
                'notes' => 'Enrollment demo tahun ajaran '.$academicYear->name.'.',
            ]);
        }
    }
}
