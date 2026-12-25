<?php

namespace Database\Seeders;

use App\Models\ScheduleOccurrence;
use App\Models\StudentAttendance;
use App\Models\User;
use App\Services\StudentAttendanceService;
use Illuminate\Database\Seeder;

class StudentAttendanceSeeder extends Seeder
{
    /** Seed submitted attendance for sample occurrences and leave others unsubmitted. */
    public function run(): void
    {
        StudentAttendance::query()->delete();

        ScheduleOccurrence::query()
            ->where('status', 'completed')
            ->update(['status' => 'scheduled']);

        $service = app(StudentAttendanceService::class);
        $fallbackActor = User::query()
            ->where('email', 'test@example.com')
            ->first() ?? User::query()->orderBy('id')->first();

        $statuses = StudentAttendance::STATUSES;
        $statusIndex = 0;

        $occurrences = ScheduleOccurrence::query()
            ->with('teacher.user')
            ->where('status', 'scheduled')
            ->orderBy('session_date')
            ->orderBy('start_at')
            ->orderBy('id')
            ->limit(4)
            ->get();

        foreach ($occurrences as $occurrence) {
            $roster = $service->rosterFor($occurrence);

            if ($roster->isEmpty()) {
                continue;
            }

            $actor = $occurrence->teacher?->user ?? $fallbackActor;

            if (! $actor) {
                continue;
            }

            $entries = [];

            foreach ($roster as $student) {
                $entries[$student->id] = [
                    'status' => $statuses[$statusIndex % count($statuses)],
                    'notes' => null,
                ];
                $statusIndex++;
            }

            $service->submit($occurrence, $entries, $actor);
        }
    }
}
