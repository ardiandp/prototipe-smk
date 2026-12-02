<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    /** Run the database seeds. */
    public function run(): void
    {
        $academicYear = AcademicYear::where('status', 'active')->orderByDesc('start_date')->first();

        if (! $academicYear) {
            return;
        }

        $startYear = (int) $academicYear->start_date->format('Y');
        $endYear = (int) $academicYear->end_date->format('Y');

        Semester::updateOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'Ganjil'],
            [
                'start_date' => $academicYear->start_date->toDateString(),
                'end_date' => $startYear.'-12-31',
                'status' => 'active',
            ]
        );

        Semester::updateOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'Genap'],
            [
                'start_date' => $endYear.'-01-01',
                'end_date' => $academicYear->end_date->toDateString(),
                'status' => 'draft',
            ]
        );

        // Keep the active flag unique per academic year.
        Semester::where('academic_year_id', $academicYear->id)
            ->where('status', 'active')
            ->where('name', '!=', 'Ganjil')
            ->update(['status' => 'draft']);
    }
}
