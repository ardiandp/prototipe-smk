<?php

namespace Database\Seeders;

use App\Models\SchoolDay;
use Illuminate\Database\Seeder;

class SchoolDaySeeder extends Seeder
{
    /** Seed deterministic active school days from Monday through Friday. */
    public function run(): void
    {
        SchoolDay::query()->delete();

        $days = [
            ['day_of_week' => 1, 'name' => 'Senin', 'sort_order' => 1],
            ['day_of_week' => 2, 'name' => 'Selasa', 'sort_order' => 2],
            ['day_of_week' => 3, 'name' => 'Rabu', 'sort_order' => 3],
            ['day_of_week' => 4, 'name' => 'Kamis', 'sort_order' => 4],
            ['day_of_week' => 5, 'name' => 'Jumat', 'sort_order' => 5],
        ];

        foreach ($days as $day) {
            SchoolDay::query()->create($day + ['is_active' => true]);
        }
    }
}
