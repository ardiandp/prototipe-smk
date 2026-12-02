<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /** Run the database seeds. */
    public function run(): void
    {
        $activeStartYear = now()->month >= 7 ? (int) now()->format('Y') : (int) now()->format('Y') - 1;
        $previousStartYear = $activeStartYear - 1;

        AcademicYear::updateOrCreate(
            ['name' => $previousStartYear.'/'.($previousStartYear + 1)],
            [
                'start_date' => $previousStartYear.'-07-01',
                'end_date' => ($previousStartYear + 1).'-06-30',
                'status' => 'closed',
            ]
        );

        AcademicYear::updateOrCreate(
            ['name' => $activeStartYear.'/'.($activeStartYear + 1)],
            [
                'start_date' => $activeStartYear.'-07-01',
                'end_date' => ($activeStartYear + 1).'-06-30',
                'status' => 'active',
            ]
        );
    }
}
