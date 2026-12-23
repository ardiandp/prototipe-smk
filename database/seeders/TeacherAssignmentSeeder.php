<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Database\Seeder;

class TeacherAssignmentSeeder extends Seeder
{
    /** Seed active teaching assignments derived from the active curriculum mappings. */
    public function run(): void
    {
        TeacherAssignment::query()->delete();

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

        $curriculum = Curriculum::query()
            ->where('academic_year_id', $academicYear->id)
            ->orderBy('id')
            ->first();

        $teachers = Teacher::query()
            ->active()
            ->orderBy('employee_number')
            ->orderBy('full_name')
            ->get();

        $classes = SchoolClass::query()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        if (! $semester || ! $curriculum || $teachers->isEmpty() || $classes->isEmpty()) {
            return;
        }

        $mappings = $curriculum->curriculumSubjects()
            ->with('subject')
            ->orderBy('education_level_id')
            ->orderBy('competency_id')
            ->orderBy('id')
            ->get();

        $teacherIndex = 0;

        foreach ($classes as $class) {
            $classMappings = $mappings->filter(function ($mapping) use ($class): bool {
                if ((int) $mapping->education_level_id !== (int) $class->education_level_id) {
                    return false;
                }

                return $mapping->competency_id === null
                    || (int) $mapping->competency_id === (int) $class->competency_id;
            });

            foreach ($classMappings as $mapping) {
                $teacher = $teachers[$teacherIndex % $teachers->count()];
                $teacherIndex++;

                TeacherAssignment::query()->create([
                    'teacher_id' => $teacher->id,
                    'subject_id' => $mapping->subject_id,
                    'class_id' => $class->id,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester->id,
                    'allocated_hours' => $mapping->weekly_hours,
                    'status' => 'active',
                ]);
            }
        }
    }
}
