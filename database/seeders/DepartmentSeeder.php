<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /** Seed deterministic fictional departments. */
    public function run(): void
    {
        $departments = [
            [
                'code' => 'TI',
                'name' => 'Teknologi Informasi',
                'description' => 'Bidang keahlian teknologi informasi.',
            ],
            [
                'code' => 'BIS',
                'name' => 'Bisnis dan Manajemen',
                'description' => 'Bidang keahlian bisnis dan manajemen.',
            ],
            [
                'code' => 'PAR',
                'name' => 'Pariwisata',
                'description' => 'Bidang keahlian pariwisata.',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['code' => $department['code']],
                $department + ['status' => true]
            );
        }
    }
}
