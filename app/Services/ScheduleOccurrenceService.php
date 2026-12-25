<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleOccurrence;
use App\Models\ScheduleVersion;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScheduleOccurrenceService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    /**
     * Generate actual sessions for the selected date range from a published
     * weekly schedule version. Existing occurrences are never overwritten.
     *
     * @return array{created: int, skipped: int, total: int, start_date: string, end_date: string}
     */
    public function generate(
        ScheduleVersion $version,
        string $startDate,
        string $endDate,
        User $actor,
        ?Request $request = null
    ): array {
        $start = CarbonImmutable::parse($startDate)->startOfDay();
        $end = CarbonImmutable::parse($endDate)->startOfDay();

        if ($end->lt($start)) {
            throw ValidationException::withMessages([
                'end_date' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
            ]);
        }

        return DB::transaction(function () use ($version, $start, $end, $actor, $request): array {
            $version = ScheduleVersion::query()
                ->with([
                    'schedules.startPeriodSlot',
                    'schedules.endPeriodSlot',
                ])
                ->findOrFail($version->getKey());

            if ($version->status !== 'published') {
                throw ValidationException::withMessages([
                    'schedule_version_id' => 'Sesi aktual hanya dapat dihasilkan dari versi jadwal berstatus Dipublikasikan.',
                ]);
            }

            $schedules = $version->schedules;

            if ($schedules->isEmpty()) {
                throw ValidationException::withMessages([
                    'schedule_version_id' => 'Versi jadwal belum memiliki entri mingguan untuk dihasilkan menjadi sesi aktual.',
                ]);
            }

            $scheduleIds = $schedules->pluck('id')->all();
            $existingBefore = ScheduleOccurrence::query()
                ->whereIn('schedule_id', $scheduleIds)
                ->count();

            $created = 0;
            $skipped = 0;

            foreach ($schedules as $schedule) {
                $startSlot = $schedule->startPeriodSlot;
                $endSlot = $schedule->endPeriodSlot;

                if (! $startSlot || ! $endSlot) {
                    throw ValidationException::withMessages([
                        'schedule_version_id' => 'Entri jadwal #'.$schedule->id.' memiliki slot jam pelajaran yang tidak valid.',
                    ]);
                }

                $startAt = $this->normalizeTime($startSlot->start_time);
                $endAt = $this->normalizeTime($endSlot->end_time);

                $date = $start->copy();

                while ($date->lte($end)) {
                    if ($date->dayOfWeekIso === (int) $schedule->day_of_week) {
                        $sessionDate = $date->toDateString();

                        if ($this->occurrenceAlreadyExists($schedule, $sessionDate, $startAt, $endAt)) {
                            $skipped++;
                        } else {
                            ScheduleOccurrence::query()->create([
                                'schedule_id' => $schedule->id,
                                'session_date' => $sessionDate,
                                'start_at' => $startAt,
                                'end_at' => $endAt,
                                'teacher_id' => $schedule->teacher_id,
                                'class_id' => $schedule->class_id,
                                'subject_id' => $schedule->subject_id,
                                'classroom_id' => $schedule->classroom_id,
                                'status' => 'scheduled',
                            ]);
                            $created++;
                        }
                    }

                    $date = $date->addDay();
                }
            }

            $total = ScheduleOccurrence::query()
                ->whereIn('schedule_id', $scheduleIds)
                ->count();

            $this->auditLogger->log(
                $actor,
                'schedule_occurrences.generated',
                'schedule_version',
                $version->id,
                ['occurrence_count' => $existingBefore],
                [
                    'schedule_config_id' => $version->schedule_config_id,
                    'version_number' => $version->version_number,
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'created' => $created,
                    'skipped' => $skipped,
                    'total' => $total,
                ],
                $request
            );

            return [
                'created' => $created,
                'skipped' => $skipped,
                'total' => $total,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
            ];
        });
    }

    /** Cancel a scheduled occurrence with a mandatory reason and audit log. */
    public function cancel(
        ScheduleOccurrence $occurrence,
        User $actor,
        string $reason,
        ?Request $request = null
    ): ScheduleOccurrence {
        $reason = trim($reason);

        if ($reason === '') {
            throw ValidationException::withMessages([
                'reason' => 'Alasan pembatalan wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($occurrence, $actor, $reason, $request): ScheduleOccurrence {
            $occurrence = ScheduleOccurrence::query()->findOrFail($occurrence->getKey());

            if ($occurrence->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya sesi berstatus Terjadwal yang dapat dibatalkan.',
                ]);
            }

            $occurrence->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
            ]);

            $this->auditLogger->log(
                $actor,
                'schedule_occurrence.cancelled',
                'schedule_occurrence',
                $occurrence->id,
                ['status' => 'scheduled', 'cancellation_reason' => null],
                [
                    'status' => 'cancelled',
                    'cancellation_reason' => $reason,
                    'schedule_id' => $occurrence->schedule_id,
                    'session_date' => $occurrence->session_date?->toDateString(),
                ],
                $request
            );

            return $occurrence->refresh();
        });
    }

    /**
     * Determine whether a session already occupies this schedule slot or class period.
     */
    private function occurrenceAlreadyExists(
        Schedule $schedule,
        string $sessionDate,
        string $startAt,
        string $endAt
    ): bool {
        return ScheduleOccurrence::query()
            ->whereDate('session_date', $sessionDate)
            ->where(function ($query) use ($schedule, $startAt, $endAt): void {
                $query->where('schedule_id', $schedule->id)
                    ->orWhere(function ($query) use ($schedule, $startAt, $endAt): void {
                        $query->where('class_id', $schedule->class_id)
                            ->where('start_at', '<', $endAt)
                            ->where('end_at', '>', $startAt);
                    });
            })
            ->exists();
    }

    /** Normalize a slot time value to HH:MM:SS for consistent comparisons. */
    private function normalizeTime(?string $time): string
    {
        $parts = explode(':', (string) $time);

        return sprintf(
            '%02d:%02d:%02d',
            (int) ($parts[0] ?? 0),
            (int) ($parts[1] ?? 0),
            (int) ($parts[2] ?? 0)
        );
    }
}
