<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleConfig;
use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\SchoolDay;
use App\Models\StudentAttendance;
use App\Models\TeacherAssignment;
use App\Models\User;
use App\Services\ScheduleValidator;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Seed one valid published schedule version and one intentionally
     * conflicting draft scenario that must remain unpublished.
     */
    public function run(): void
    {
        StudentAttendance::query()->delete();
        ScheduleOccurrence::query()->delete();
        Schedule::query()->delete();

        $config = ScheduleConfig::query()
            ->with(['academicYear', 'semester'])
            ->orderByDesc('id')
            ->first();

        if (! $config) {
            return;
        }

        $creator = User::query()
            ->where('email', 'test@example.com')
            ->first() ?? User::query()->orderBy('id')->first();

        $draftVersion = ScheduleVersion::query()
            ->where('schedule_config_id', $config->id)
            ->where('status', 'draft')
            ->orderByDesc('version_number')
            ->first();

        if (! $draftVersion && $creator) {
            $draftVersion = ScheduleVersion::query()->create([
                'schedule_config_id' => $config->id,
                'version_number' => ((int) ScheduleVersion::query()
                    ->where('schedule_config_id', $config->id)
                    ->max('version_number')) + 1,
                'status' => 'draft',
                'created_by' => $creator->id,
                'notes' => 'Draft awal untuk penyusunan jadwal mingguan.',
            ]);
        }

        $publishedVersion = ScheduleVersion::query()
            ->where('schedule_config_id', $config->id)
            ->where('status', 'published')
            ->orderByDesc('version_number')
            ->first();

        if (! $publishedVersion && $creator) {
            $publishedVersion = ScheduleVersion::query()->create([
                'schedule_config_id' => $config->id,
                'version_number' => ((int) ScheduleVersion::query()
                    ->where('schedule_config_id', $config->id)
                    ->max('version_number')) + 1,
                'status' => 'published',
                'created_by' => $creator->id,
                'published_by' => $creator->id,
                'published_at' => '2026-07-13 08:00:00',
                'notes' => 'Versi publikasi valid untuk demo jadwal aktif.',
            ]);
        }

        if (! $publishedVersion) {
            return;
        }

        $assignments = TeacherAssignment::query()
            ->active()
            ->with(['teacher', 'subject', 'schoolClass'])
            ->where('academic_year_id', $config->academic_year_id)
            ->where('semester_id', $config->semester_id)
            ->orderBy('id')
            ->get();

        $classrooms = Classroom::query()
            ->active()
            ->orderByDesc('capacity')
            ->orderBy('code')
            ->get();

        $periodSlots = PeriodSlot::query()
            ->active()
            ->where('slot_type', 'lesson')
            ->orderBy('period_number')
            ->get();

        $days = SchoolDay::query()
            ->active()
            ->orderBy('sort_order')
            ->pluck('day_of_week')
            ->map(fn ($day): int => (int) $day)
            ->all();

        if ($days === []) {
            $days = [1, 2, 3, 4, 5];
        }

        if ($assignments->isEmpty() || $classrooms->isEmpty() || $periodSlots->isEmpty()) {
            return;
        }

        $validator = app(ScheduleValidator::class);
        $createdPublished = 0;

        foreach ($assignments as $assignment) {
            if ($createdPublished >= 12) {
                break;
            }

            foreach ($days as $dayOfWeek) {
                if ($createdPublished >= 12) {
                    break;
                }

                foreach ($periodSlots as $periodSlot) {
                    if ($createdPublished >= 12) {
                        break;
                    }

                    foreach ($classrooms as $classroom) {
                        $data = [
                            'schedule_version_id' => $publishedVersion->id,
                            'teacher_assignment_id' => $assignment->id,
                            'class_id' => $assignment->class_id,
                            'teacher_id' => $assignment->teacher_id,
                            'subject_id' => $assignment->subject_id,
                            'classroom_id' => $classroom->id,
                            'day_of_week' => (int) $dayOfWeek,
                            'start_period_slot_id' => $periodSlot->id,
                            'end_period_slot_id' => $periodSlot->id,
                        ];

                        if ($validator->validateSchedule($data) !== []) {
                            continue;
                        }

                        Schedule::query()->create($data + ['status' => 'published']);
                        $createdPublished++;

                        break 3;
                    }
                }
            }
        }

        $this->call(ScheduleOccurrenceSeeder::class);

        if (! $draftVersion) {
            return;
        }

        // Intentionally conflicting draft: duplicate one published entry twice
        // in the draft version so teacher, class and room conflicts exist and
        // the version must remain unpublished.
        $sample = Schedule::query()
            ->where('schedule_version_id', $publishedVersion->id)
            ->orderBy('id')
            ->first();

        if (! $sample) {
            return;
        }

        for ($copy = 0; $copy < 2; $copy++) {
            Schedule::query()->create([
                'schedule_version_id' => $draftVersion->id,
                'teacher_assignment_id' => $sample->teacher_assignment_id,
                'class_id' => $sample->class_id,
                'teacher_id' => $sample->teacher_id,
                'subject_id' => $sample->subject_id,
                'classroom_id' => $sample->classroom_id,
                'day_of_week' => $sample->day_of_week,
                'start_period_slot_id' => $sample->start_period_slot_id,
                'end_period_slot_id' => $sample->end_period_slot_id,
                'status' => 'draft',
            ]);
        }
    }
}
