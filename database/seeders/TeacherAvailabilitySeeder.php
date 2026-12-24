<?php

namespace Database\Seeders;

use App\Models\PeriodSlot;
use App\Models\Teacher;
use App\Models\TeacherAvailability;
use Illuminate\Database\Seeder;

class TeacherAvailabilitySeeder extends Seeder
{
    /** Seed deterministic teacher availability exceptions. */
    public function run(): void
    {
        TeacherAvailability::query()->delete();

        $teachers = Teacher::query()
            ->active()
            ->orderBy('employee_number')
            ->orderBy('full_name')
            ->limit(2)
            ->get();

        $slots = PeriodSlot::query()
            ->active()
            ->where('slot_type', 'lesson')
            ->orderBy('period_number')
            ->limit(2)
            ->get();

        if ($teachers->count() < 2 || $slots->count() < 2) {
            return;
        }

        TeacherAvailability::query()->create([
            'teacher_id' => $teachers[0]->id,
            'day_of_week' => 1,
            'period_slot_id' => $slots[0]->id,
            'is_available' => false,
            'reason' => 'Rapat dinas / tugas luar sekolah',
        ]);

        TeacherAvailability::query()->create([
            'teacher_id' => $teachers[1]->id,
            'day_of_week' => 5,
            'period_slot_id' => $slots[1]->id,
            'is_available' => false,
            'reason' => 'Kegiatan pengembangan profesi guru',
        ]);
    }
}
