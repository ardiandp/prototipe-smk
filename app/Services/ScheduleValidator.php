<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\SchoolDay;
use App\Models\TeacherAvailability;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ScheduleValidator
{
    /**
     * Determine whether the teacher is available for the given day and period slot.
     *
     * Only an explicit unavailable record blocks a slot; a missing record means
     * the teacher has no restriction configured for that slot.
     */
    public function isTeacherAvailable(int $teacherId, int $dayOfWeek, int $periodSlotId): bool
    {
        return ! $this->isTeacherUnavailable($teacherId, $dayOfWeek, $periodSlotId);
    }

    /** Determine whether the teacher is explicitly marked unavailable for the slot. */
    public function isTeacherUnavailable(int $teacherId, int $dayOfWeek, int $periodSlotId): bool
    {
        return $this->unavailableRecord($teacherId, $dayOfWeek, $periodSlotId) !== null;
    }

    /**
     * Return validation errors for the teacher availability rule.
     *
     * @return array<string, string>
     */
    public function validateTeacherAvailability(int $teacherId, int $dayOfWeek, int $periodSlotId): array
    {
        $record = $this->unavailableRecord($teacherId, $dayOfWeek, $periodSlotId);

        if ($record === null) {
            return [];
        }

        $message = 'Guru tidak tersedia pada hari dan slot jam pelajaran yang dipilih.';

        if (filled($record->reason)) {
            $message .= ' Alasan: '.$record->reason;
        }

        return ['teacher_id' => $message];
    }

    /**
     * Throw a validation exception when the teacher is unavailable for the slot.
     *
     * @throws ValidationException
     */
    public function assertTeacherAvailable(int $teacherId, int $dayOfWeek, int $periodSlotId): void
    {
        $errors = $this->validateTeacherAvailability($teacherId, $dayOfWeek, $periodSlotId);

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Validate a weekly schedule entry against slots, room capacity, teacher
     * availability and teacher/class/room overlap conflicts.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    public function validateSchedule(array $data, ?Schedule $ignore = null, bool $checkOverlaps = true): array
    {
        $errors = [];

        $startSlot = PeriodSlot::query()->find($data['start_period_slot_id'] ?? null);
        $endSlot = PeriodSlot::query()->find($data['end_period_slot_id'] ?? null);

        if (! $startSlot || ! $startSlot->is_active) {
            $errors['start_period_slot_id'] = 'Slot awal harus berupa slot jam pelajaran yang aktif.';
        } elseif ($startSlot->slot_type !== 'lesson') {
            $errors['start_period_slot_id'] = 'Slot awal harus berupa slot jam pelajaran, bukan istirahat atau upacara.';
        }

        if (! $endSlot || ! $endSlot->is_active) {
            $errors['end_period_slot_id'] = 'Slot akhir harus berupa slot jam pelajaran yang aktif.';
        } elseif ($endSlot->slot_type !== 'lesson') {
            $errors['end_period_slot_id'] = 'Slot akhir harus berupa slot jam pelajaran, bukan istirahat atau upacara.';
        }

        if ($errors !== [] || ! $startSlot || ! $endSlot) {
            return $errors;
        }

        if ((int) $endSlot->period_number < (int) $startSlot->period_number) {
            return [
                'end_period_slot_id' => 'Slot akhir harus sama dengan atau setelah slot awal.',
            ];
        }

        /** @var Collection<int, PeriodSlot> $rangeSlots */
        $rangeSlots = PeriodSlot::query()
            ->whereBetween('period_number', [
                (int) $startSlot->period_number,
                (int) $endSlot->period_number,
            ])
            ->orderBy('period_number')
            ->get();

        $expectedSlotCount = ((int) $endSlot->period_number - (int) $startSlot->period_number) + 1;
        $invalidRange = $rangeSlots->count() !== $expectedSlotCount
            || $rangeSlots->contains(fn (PeriodSlot $slot): bool => ! $slot->is_active || $slot->slot_type !== 'lesson');

        if ($invalidRange) {
            return [
                'end_period_slot_id' => 'Rentang slot jam pelajaran tidak boleh melewati istirahat, upacara, atau slot nonaktif.',
            ];
        }

        $classroom = Classroom::query()->find($data['classroom_id'] ?? null);

        if ($classroom && ! $classroom->status) {
            $errors['classroom_id'] = 'Ruang yang dipilih tidak aktif.';
        }

        $class = SchoolClass::query()->find($data['class_id'] ?? null);

        if ($class && ! $class->status) {
            $errors['class_id'] = 'Kelas yang dipilih tidak aktif.';
        }

        if ($classroom && $class && $class->capacity > $classroom->capacity) {
            $errors['classroom_id'] = 'Kapasitas ruang ('.$classroom->capacity.') tidak mencukupi kapasitas kelas ('.$class->capacity.').';
        }

        $teacherId = (int) ($data['teacher_id'] ?? 0);
        $dayOfWeek = (int) ($data['day_of_week'] ?? 0);

        if ($teacherId > 0) {
            foreach ($rangeSlots as $rangeSlot) {
                $availabilityErrors = $this->validateTeacherAvailability($teacherId, $dayOfWeek, $rangeSlot->id);

                if ($availabilityErrors !== []) {
                    $errors['teacher_assignment_id'] = $availabilityErrors['teacher_id'];
                    break;
                }
            }
        }

        if ($checkOverlaps) {
            $conflictErrors = $this->overlapErrors($data, $startSlot, $endSlot, $ignore);
            $errors += $conflictErrors;
        }

        return $errors;
    }

    /**
     * Throw a validation exception when a weekly schedule entry is invalid.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function assertScheduleValid(array $data, ?Schedule $ignore = null): void
    {
        $errors = $this->validateSchedule($data, $ignore);

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Detect overlap, availability and invalid-slot conflicts for one schedule version.
     *
     * @return array<int, array<string, mixed>>
     */
    public function detectConflicts(int $scheduleVersionId): array
    {
        $schedules = Schedule::query()
            ->where('schedule_version_id', $scheduleVersionId)
            ->with([
                'teacherAssignment',
                'teacher',
                'schoolClass',
                'subject',
                'classroom',
                'startPeriodSlot',
                'endPeriodSlot',
            ])
            ->orderBy('day_of_week')
            ->orderBy('start_period_slot_id')
            ->orderBy('id')
            ->get();

        $conflicts = [];
        $count = $schedules->count();

        for ($i = 0; $i < $count; $i++) {
            $first = $schedules[$i];
            $firstRange = $this->periodRange($first);

            if ($firstRange === null) {
                continue;
            }

            $availabilityConflicts = $this->availabilityConflictsForSchedule($first, $firstRange);

            foreach ($availabilityConflicts as $availabilityConflict) {
                $conflicts[] = $availabilityConflict;
            }

            for ($j = $i + 1; $j < $count; $j++) {
                $second = $schedules[$j];

                if ((int) $first->day_of_week !== (int) $second->day_of_week) {
                    continue;
                }

                $secondRange = $this->periodRange($second);

                if ($secondRange === null) {
                    continue;
                }

                if (! $this->rangesOverlap($firstRange[0], $firstRange[1], $secondRange[0], $secondRange[1])) {
                    continue;
                }

                $overlapStart = max($firstRange[0], $secondRange[0]);
                $overlapEnd = min($firstRange[1], $secondRange[1]);
                $dayName = SchoolDay::DAY_NAMES[(int) $first->day_of_week] ?? (string) $first->day_of_week;
                $overlapLabel = $overlapStart === $overlapEnd
                    ? 'Jam ke-'.$overlapStart
                    : 'Jam ke-'.$overlapStart.'-'.$overlapEnd;

                if ((int) $first->teacher_id === (int) $second->teacher_id) {
                    $conflicts[] = [
                        'type' => 'teacher',
                        'label' => 'Bentrok Guru',
                        'day_name' => $dayName,
                        'schedule_ids' => [$first->id, $second->id],
                        'message' => 'Guru '.($first->teacher?->full_name ?? '-')
                            .' mengajar di '.($first->schoolClass?->name ?? '-')
                            .' dan '.($second->schoolClass?->name ?? '-')
                            .' pada '.$dayName.' '.$overlapLabel.'.',
                    ];
                }

                if ((int) $first->class_id === (int) $second->class_id) {
                    $conflicts[] = [
                        'type' => 'class',
                        'label' => 'Bentrok Kelas',
                        'day_name' => $dayName,
                        'schedule_ids' => [$first->id, $second->id],
                        'message' => 'Kelas '.($first->schoolClass?->name ?? '-')
                            .' memiliki dua jadwal pada '.$dayName.' '.$overlapLabel.'.',
                    ];
                }

                if ((int) $first->classroom_id === (int) $second->classroom_id) {
                    $conflicts[] = [
                        'type' => 'room',
                        'label' => 'Bentrok Ruang',
                        'day_name' => $dayName,
                        'schedule_ids' => [$first->id, $second->id],
                        'message' => 'Ruang '.($first->classroom?->name ?? '-')
                            .' digunakan oleh dua jadwal pada '.$dayName.' '.$overlapLabel.'.',
                    ];
                }
            }
        }

        return $conflicts;
    }

    /**
     * Build overlap errors for teacher, class and room conflicts in the same version and day.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    private function overlapErrors(array $data, PeriodSlot $startSlot, PeriodSlot $endSlot, ?Schedule $ignore): array
    {
        $errors = [];
        $teacherId = (int) ($data['teacher_id'] ?? 0);
        $classId = (int) ($data['class_id'] ?? 0);
        $classroomId = (int) ($data['classroom_id'] ?? 0);

        $candidates = Schedule::query()
            ->select('schedules.*')
            ->join('period_slots as existing_start_slot', 'schedules.start_period_slot_id', '=', 'existing_start_slot.id')
            ->join('period_slots as existing_end_slot', 'schedules.end_period_slot_id', '=', 'existing_end_slot.id')
            ->where('schedules.schedule_version_id', (int) ($data['schedule_version_id'] ?? 0))
            ->where('schedules.day_of_week', (int) ($data['day_of_week'] ?? 0))
            ->when($ignore !== null, fn ($query) => $query->where('schedules.id', '!=', $ignore->getKey()))
            ->where('existing_start_slot.period_number', '<=', (int) $endSlot->period_number)
            ->where('existing_end_slot.period_number', '>=', (int) $startSlot->period_number)
            ->where(function ($query) use ($teacherId, $classId, $classroomId): void {
                $query->where('schedules.teacher_id', $teacherId)
                    ->orWhere('schedules.class_id', $classId)
                    ->orWhere('schedules.classroom_id', $classroomId);
            })
            ->get();

        foreach ($candidates as $candidate) {
            if ($teacherId > 0 && (int) $candidate->teacher_id === $teacherId && ! isset($errors['teacher_assignment_id'])) {
                $errors['teacher_assignment_id'] = 'Guru sudah memiliki jadwal lain pada hari dan rentang slot yang sama di versi ini.';
            }

            if ($classId > 0 && (int) $candidate->class_id === $classId && ! isset($errors['class_id'])) {
                $errors['class_id'] = 'Kelas sudah memiliki jadwal lain pada hari dan rentang slot yang sama di versi ini.';
            }

            if ($classroomId > 0 && (int) $candidate->classroom_id === $classroomId && ! isset($errors['classroom_id'])) {
                $errors['classroom_id'] = 'Ruang sudah digunakan oleh jadwal lain pada hari dan rentang slot yang sama di versi ini.';
            }
        }

        return $errors;
    }

    /**
     * Return the start and end period numbers for a schedule entry.
     *
     * @return array{0: int, 1: int}|null
     */
    private function periodRange(Schedule $schedule): ?array
    {
        $start = $schedule->startPeriodSlot?->period_number;
        $end = $schedule->endPeriodSlot?->period_number;

        if ($start === null || $end === null) {
            return null;
        }

        return [(int) $start, (int) $end];
    }

    /** Determine whether two inclusive period ranges overlap. */
    private function rangesOverlap(int $startA, int $endA, int $startB, int $endB): bool
    {
        return $startA <= $endB && $endA >= $startB;
    }

    /**
     * Build teacher availability conflicts for a single schedule entry.
     *
     * @param  array{0: int, 1: int}  $range
     * @return array<int, array<string, mixed>>
     */
    private function availabilityConflictsForSchedule(Schedule $schedule, array $range): array
    {
        $slots = PeriodSlot::query()
            ->whereBetween('period_number', $range)
            ->orderBy('period_number')
            ->get();

        $dayName = SchoolDay::DAY_NAMES[(int) $schedule->day_of_week] ?? (string) $schedule->day_of_week;

        foreach ($slots as $slot) {
            $availabilityErrors = $this->validateTeacherAvailability(
                (int) $schedule->teacher_id,
                (int) $schedule->day_of_week,
                $slot->id
            );

            if ($availabilityErrors !== []) {
                return [[
                    'type' => 'availability',
                    'label' => 'Guru Tidak Tersedia',
                    'day_name' => $dayName,
                    'schedule_ids' => [$schedule->id],
                    'message' => 'Guru '.($schedule->teacher?->full_name ?? '-')
                        .' untuk kelas '.($schedule->schoolClass?->name ?? '-')
                        .' pada '.$dayName.' Jam ke-'.$slot->period_number
                        .': '.$availabilityErrors['teacher_id'],
                ]];
            }
        }

        return [];
    }

    /** Find the active unavailable availability record for the teacher and slot. */
    private function unavailableRecord(int $teacherId, int $dayOfWeek, int $periodSlotId): ?TeacherAvailability
    {
        return TeacherAvailability::query()
            ->where('teacher_id', $teacherId)
            ->where('day_of_week', $dayOfWeek)
            ->where('period_slot_id', $periodSlotId)
            ->where('is_available', false)
            ->first(['id', 'reason']);
    }
}
