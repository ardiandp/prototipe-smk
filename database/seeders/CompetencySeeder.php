<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Department;
use Illuminate\Database\Seeder;

class CompetencySeeder extends Seeder
{
    /** Seed deterministic fictional competencies. */
    public function run(): void
    {
        $departments = Department::query()->pluck('id', 'code');

        $competencies = [
            [
                'department_id' => $departments['TI'] ?? null,
                'code' => 'RPL',
                'name' => 'Rekayasa Perangkat Lunak',
                'description' => 'Pengembangan aplikasi dan perangkat lunak.',
            ],
            [
                'department_id' => $departments['TI'] ?? null,
                'code' => 'TKJ',
                'name' => 'Teknik Komputer dan Jaringan',
                'description' => 'Instalasi dan pemeliharaan jaringan komputer.',
            ],
            [
                'department_id' => $departments['BIS'] ?? null,
                'code' => 'AKL',
                'name' => 'Akuntansi dan Keuangan Lembaga',
                'description' => 'Pencatatan dan pelaporan keuangan.',
            ],
            [
                'department_id' => $departments['PAR'] ?? null,
                'code' => 'KUL',
                'name' => 'Kuliner',
                'description' => 'Pengolahan dan penyajian makanan.',
            ],
        ];

        foreach ($competencies as $competency) {
            Competency::updateOrCreate(
                ['code' => $competency['code']],
                $competency + ['status' => true]
            );
        }
    }
}
