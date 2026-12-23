<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\EducationLevel;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /** Seed deterministic fictional classes (rombel). */
    public function run(): void
    {
        $competencies = Competency::query()->pluck('id', 'code');
        $levels = EducationLevel::query()->pluck('id', 'code');

        $classes = [
            ['name' => 'X RPL 1', 'competency' => 'RPL', 'level' => 'X'],
            ['name' => 'X TKJ 1', 'competency' => 'TKJ', 'level' => 'X'],
            ['name' => 'X AKL 1', 'competency' => 'AKL', 'level' => 'X'],
            ['name' => 'XI RPL 1', 'competency' => 'RPL', 'level' => 'XI'],
            ['name' => 'XI TKJ 1', 'competency' => 'TKJ', 'level' => 'XI'],
            ['name' => 'XI AKL 1', 'competency' => 'AKL', 'level' => 'XI'],
            ['name' => 'XII RPL 1', 'competency' => 'RPL', 'level' => 'XII'],
            ['name' => 'XII TKJ 1', 'competency' => 'TKJ', 'level' => 'XII'],
            ['name' => 'XII AKL 1', 'competency' => 'AKL', 'level' => 'XII'],
        ];

        foreach ($classes as $class) {
            SchoolClass::updateOrCreate(
                [
                    'name' => $class['name'],
                    'competency_id' => $competencies[$class['competency']] ?? null,
                    'education_level_id' => $levels[$class['level']] ?? null,
                ],
                [
                    'capacity' => 32,
                    'status' => true,
                ]
            );
        }
    }
}
