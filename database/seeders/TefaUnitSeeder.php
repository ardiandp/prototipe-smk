<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\TefaUnit;
use Illuminate\Database\Seeder;

class TefaUnitSeeder extends Seeder
{
    public function run(): void
    {
        $competencies = Competency::query()->orderBy('id')->pluck('id');

        $units = [
            [
                'name' => 'Pembuatan Baju',
                'code' => 'TEFA-001',
                'competency_id' => $competencies->first(),
                'description' => 'Unit produksi baju sekolah',
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Pembuatan Pakaian',
                'code' => 'TEFA-002',
                'competency_id' => $competencies->first(),
                'description' => 'Unit produksi pakaian umum',
                'capacity' => 25,
                'status' => 'active',
            ],
            [
                'name' => 'Kebun Organik',
                'code' => 'TEFA-003',
                'competency_id' => $competencies->get(1, $competencies->first()),
                'description' => 'Unit pertanian organik',
                'capacity' => 20,
                'status' => 'planned',
            ],
        ];

        foreach ($units as $unit) {
            TefaUnit::query()->updateOrCreate(['code' => $unit['code']], $unit);
        }
    }
}
