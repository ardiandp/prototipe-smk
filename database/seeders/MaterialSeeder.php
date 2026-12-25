<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'name' => 'Kain',
                'code' => 'MTL-001',
                'unit' => 'meter',
                'current_stock' => 100,
                'minimum_stock' => 20,
                'description' => 'Kain untuk penghasilan TEFA',
            ],
            [
                'name' => 'Benang',
                'code' => 'MTL-002',
                'unit' => 'rol',
                'current_stock' => 50,
                'minimum_stock' => 10,
                'description' => 'Benang untuk jahit',
            ],
            [
                'name' => 'Kancing',
                'code' => 'MTL-003',
                'unit' => 'pcs',
                'current_stock' => 1000,
                'minimum_stock' => 100,
                'description' => 'Kancing pakaian',
            ],
        ];

        foreach ($materials as $material) {
            Material::query()->updateOrCreate(['code' => $material['code']], $material);
        }
    }
}
