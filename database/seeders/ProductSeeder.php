<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\TefaUnit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $tefaUnits = TefaUnit::all()->pluck('id');

        $products = [
            [
                'tefa_unit_id' => $tefaUnits->first(),
                'name' => 'Seragam Sekolah',
                'code' => 'PRD-001',
                'description' => 'Seragam lengkap siswa',
                'base_price' => 50000,
                'stock' => 50,
                'status' => 'available',
            ],
            [
                'tefa_unit_id' => $tefaUnits->random(),
                'name' => 'Sepatu Sekolah',
                'code' => 'PRD-002',
                'description' => 'Sepatu formal siswa',
                'base_price' => 120000,
                'stock' => 30,
                'status' => 'available',
            ],
            [
                'tefa_unit_id' => $tefaUnits->random(),
                'name' => 'Tas Pelajaran',
                'code' => 'PRD-003',
                'description' => 'Tas untuk menghartikan alat tulis',
                'base_price' => 85000,
                'stock' => 40,
                'status' => 'out_of_stock',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}