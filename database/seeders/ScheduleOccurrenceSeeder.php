<?php

namespace Database\Seeders;

use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\StudentAttendance;
use App\Models\User;
use App\Services\ScheduleOccurrenceService;
use Illuminate\Database\Seeder;

class ScheduleOccurrenceSeeder extends Seeder
{
    /** Generate at least two weeks of demo occurrences from the published schedule. */
    public function run(): void
    {
        StudentAttendance::query()->delete();
        ScheduleOccurrence::query()->delete();

        $publishedVersion = ScheduleVersion::query()
            ->where('status', 'published')
            ->whereHas('schedules')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        if (! $publishedVersion) {
            return;
        }

        $actor = User::query()
            ->where('email', 'test@example.com')
            ->first() ?? User::query()->orderBy('id')->first();

        if (! $actor) {
            return;
        }

        $startDate = now()->startOfWeek()->toDateString();
        $endDate = now()->startOfWeek()->addDays(13)->toDateString();

        app(ScheduleOccurrenceService::class)->generate(
            $publishedVersion,
            $startDate,
            $endDate,
            $actor
        );
    }
}
