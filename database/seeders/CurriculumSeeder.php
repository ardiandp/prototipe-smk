<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Competency;
use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    /** Seed one active curriculum per active academic year and its subject mappings. */
    public function run(): void
    {
        $academicYears = AcademicYear::query()->where('status', 'active')->get();

        if ($academicYears->isEmpty()) {
            $academicYears = AcademicYear::query()->get();
        }

        $subjects = Subject::query()->pluck('id', 'code');
        $levels = EducationLevel::query()->pluck('id', 'code');
        $competencies = Competency::query()->pluck('id', 'code');

        $commonMappings = [
            ['X', 'PABP', 3],
            ['X', 'PPKN', 2],
            ['X', 'BIND', 4],
            ['X', 'MTK', 4],
            ['X', 'BING', 3],
            ['X', 'PJOK', 3],
            ['XI', 'PABP', 3],
            ['XI', 'PPKN', 2],
            ['XI', 'BIND', 4],
            ['XI', 'MTK', 4],
            ['XI', 'BING', 3],
            ['XI', 'PJOK', 3],
            ['XII', 'PABP', 3],
            ['XII', 'PPKN', 2],
            ['XII', 'BIND', 4],
            ['XII', 'MTK', 4],
            ['XII', 'BING', 3],
            ['XII', 'PJOK', 3],
        ];

        $vocationalMappings = [
            ['X', 'PD', 'RPL', 4],
            ['X', 'BD', 'RPL', 4],
            ['XI', 'PWPB', 'RPL', 5],
            ['XI', 'BD', 'RPL', 4],
            ['XII', 'RPL', 'RPL', 6],
            ['XII', 'PWPB', 'RPL', 5],
            ['X', 'KJD', 'TKJ', 4],
            ['X', 'SK', 'TKJ', 3],
            ['XI', 'WAN', 'TKJ', 5],
            ['XI', 'ADJ', 'TKJ', 5],
            ['XII', 'WAN', 'TKJ', 5],
            ['XII', 'ADJ', 'TKJ', 6],
            ['X', 'AKD', 'AKL', 4],
            ['X', 'PBD', 'AKL', 4],
            ['XI', 'PAPJ', 'AKL', 5],
            ['XII', 'PAPJ', 'AKL', 6],
            ['XII', 'PKK', 'AKL', 4],
        ];

        foreach ($academicYears as $academicYear) {
            $curriculum = Curriculum::updateOrCreate(
                [
                    'academic_year_id' => $academicYear->id,
                    'name' => 'Kurikulum Operasional '.$academicYear->name,
                ],
                ['status' => 'active']
            );

            foreach ($commonMappings as [$levelCode, $subjectCode, $weeklyHours]) {
                if (! isset($levels[$levelCode], $subjects[$subjectCode])) {
                    continue;
                }

                CurriculumSubject::updateOrCreate(
                    [
                        'curriculum_id' => $curriculum->id,
                        'subject_id' => $subjects[$subjectCode],
                        'competency_id' => null,
                        'education_level_id' => $levels[$levelCode],
                    ],
                    ['weekly_hours' => $weeklyHours]
                );
            }

            foreach ($vocationalMappings as [$levelCode, $subjectCode, $competencyCode, $weeklyHours]) {
                if (! isset($levels[$levelCode], $subjects[$subjectCode], $competencies[$competencyCode])) {
                    continue;
                }

                CurriculumSubject::updateOrCreate(
                    [
                        'curriculum_id' => $curriculum->id,
                        'subject_id' => $subjects[$subjectCode],
                        'competency_id' => $competencies[$competencyCode],
                        'education_level_id' => $levels[$levelCode],
                    ],
                    ['weekly_hours' => $weeklyHours]
                );
            }
        }
    }
}
