<?php

namespace Database\Seeders;

use App\Models\PeriodSlot;
use App\Models\TeacherAvailability;
use Illuminate\Database\Seeder;

class PeriodSlotSeeder extends Seeder
{
    /** Seed deterministic non-overlapping ceremony, lesson and break slots. */
    public function run(): void
    {
        TeacherAvailability::query()->delete();
        PeriodSlot::query()->delete();

        $slots = [
            ['period_number' => 1, 'name' => 'Upacara Bendera', 'start_time' => '07:00', 'end_time' => '07:45', 'slot_type' => 'ceremony'],
            ['period_number' => 2, 'name' => 'Jam Ke-1', 'start_time' => '07:45', 'end_time' => '08:25', 'slot_type' => 'lesson'],
            ['period_number' => 3, 'name' => 'Jam Ke-2', 'start_time' => '08:25', 'end_time' => '09:05', 'slot_type' => 'lesson'],
            ['period_number' => 4, 'name' => 'Jam Ke-3', 'start_time' => '09:05', 'end_time' => '09:45', 'slot_type' => 'lesson'],
            ['period_number' => 5, 'name' => 'Istirahat 1', 'start_time' => '09:45', 'end_time' => '10:00', 'slot_type' => 'break'],
            ['period_number' => 6, 'name' => 'Jam Ke-4', 'start_time' => '10:00', 'end_time' => '10:40', 'slot_type' => 'lesson'],
            ['period_number' => 7, 'name' => 'Jam Ke-5', 'start_time' => '10:40', 'end_time' => '11:20', 'slot_type' => 'lesson'],
            ['period_number' => 8, 'name' => 'Jam Ke-6', 'start_time' => '11:20', 'end_time' => '12:00', 'slot_type' => 'lesson'],
            ['period_number' => 9, 'name' => 'Istirahat 2', 'start_time' => '12:00', 'end_time' => '12:30', 'slot_type' => 'break'],
            ['period_number' => 10, 'name' => 'Jam Ke-7', 'start_time' => '12:30', 'end_time' => '13:10', 'slot_type' => 'lesson'],
            ['period_number' => 11, 'name' => 'Jam Ke-8', 'start_time' => '13:10', 'end_time' => '13:50', 'slot_type' => 'lesson'],
            ['period_number' => 12, 'name' => 'Jam Ke-9', 'start_time' => '13:50', 'end_time' => '14:30', 'slot_type' => 'lesson'],
            ['period_number' => 13, 'name' => 'Jam Ke-10', 'start_time' => '14:30', 'end_time' => '15:10', 'slot_type' => 'lesson'],
        ];

        foreach ($slots as $slot) {
            PeriodSlot::query()->create($slot + ['is_active' => true]);
        }
    }
}
