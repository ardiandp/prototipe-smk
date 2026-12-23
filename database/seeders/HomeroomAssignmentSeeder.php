<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassHomeroomAssignment;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class HomeroomAssignmentSeeder extends Seeder
{
    /** Seed one active homeroom teacher per active class for the active academic year. */
    public function run(): void
    {
        $academicYear = AcademicYear::query()
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->first();

        if (! $academicYear) {
            return;
        }

        $classes = SchoolClass::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $teachers = Teacher::query()
            ->active()
            ->orderBy('employee_number')
            ->orderBy('full_name')
            ->get();

        ClassHomeroomAssignment::query()->delete();

        $limit = min($classes->count(), $teachers->count());

        for ($index = 0; $index < $limit; $index++) {
            ClassHomeroomAssignment::query()->create([
                'teacher_id' => $teachers[$index]->id,
                'class_id' => $classes[$index]->id,
                'academic_year_id' => $academicYear->id,
                'start_date' => $academicYear->start_date->toDateString(),
                'end_date' => null,
                'status' => 'active',
            ]);
        }
    }
}
