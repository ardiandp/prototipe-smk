<?php

namespace App\Services;

use App\Models\TeacherAvailability;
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
