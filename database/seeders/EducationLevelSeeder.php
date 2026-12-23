<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;

class EducationLevelSeeder extends Seeder
{
    /** Seed deterministic education levels X, XI, XII. */
    public function run(): void
    {
        $levels = [
            ['code' => 'X', 'name' => 'Kelas X', 'sort_order' => 1],
            ['code' => 'XI', 'name' => 'Kelas XI', 'sort_order' => 2],
            ['code' => 'XII', 'name' => 'Kelas XII', 'sort_order' => 3],
        ];

        foreach ($levels as $level) {
            EducationLevel::updateOrCreate(
                ['code' => $level['code']],
                $level
            );
        }
    }
}
