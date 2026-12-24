<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleVersion;
use App\Models\SchoolDay;
use App\Models\TeacherAssignment;
use App\Services\ScheduleValidator;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /** Seed deterministic valid draft weekly schedules for the latest draft version. */
    public function run(): void
    {
        Schedule::query()->delete();

        $scheduleVersion = ScheduleVersion::query()
            ->where('status', 'draft')
            ->with('scheduleConfig')
            ->orderByDesc('schedule_config_id')
            ->orderByDesc('version_number')
            ->first();

        $config = $scheduleVersion?->scheduleConfig;

        if (! $scheduleVersion || ! $config) {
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
        $created = 0;

        foreach ($assignments as $assignment) {
            if ($created >= 12) {
                break;
            }

            foreach ($days as $dayOfWeek) {
                if ($created >= 12) {
                    break;
                }

                foreach ($periodSlots as $periodSlot) {
                    if ($created >= 12) {
                        break;
                    }

                    foreach ($classrooms as $classroom) {
                        $data = [
                            'schedule_version_id' => $scheduleVersion->id,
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

                        Schedule::query()->create($data + ['status' => 'draft']);
                        $created++;

                        break 3;
                    }
                }
            }
        }
    }
}
