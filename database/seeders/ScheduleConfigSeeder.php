<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Schedule;
use App\Models\ScheduleConfig;
use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\Semester;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScheduleConfigSeeder extends Seeder
{
    /** Seed a deterministic schedule configuration with its initial draft version. */
    public function run(): void
    {
        StudentAttendance::query()->delete();
        ScheduleOccurrence::query()->delete();
        Schedule::query()->delete();
        ScheduleVersion::query()->delete();
        ScheduleConfig::query()->delete();

        $academicYear = AcademicYear::query()
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->first();

        if (! $academicYear) {
            return;
        }

        $semester = Semester::query()
            ->where('academic_year_id', $academicYear->id)
            ->orderByRaw("case when status = 'active' then 0 else 1 end")
            ->orderBy('start_date')
            ->first();

        $creator = User::query()
            ->where('email', 'test@example.com')
            ->first() ?? User::query()->orderBy('id')->first();

        if (! $semester || ! $creator) {
            return;
        }

        $scheduleConfig = ScheduleConfig::query()->create([
            'academic_year_id' => $academicYear->id,
            'semester_id' => $semester->id,
            'name' => 'Jadwal Pelajaran Reguler',
            'status' => 'active',
        ]);

        ScheduleVersion::query()->create([
            'schedule_config_id' => $scheduleConfig->id,
            'version_number' => 1,
            'status' => 'draft',
            'created_by' => $creator->id,
            'notes' => 'Draft awal untuk penyusunan jadwal mingguan.',
        ]);
    }
}
