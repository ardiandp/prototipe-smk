<?php

namespace App\Services;

use App\Models\ScheduleOccurrence;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentAttendanceService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    /**
     * Load students whose class enrollment is effective on the session date.
     *
     * @return Collection<int, Student>
     */
    public function rosterFor(ScheduleOccurrence $occurrence): Collection
    {
        $sessionDate = $occurrence->session_date?->toDateString();

        if ($sessionDate === null) {
            return new Collection;
        }

        return Student::query()
            ->whereHas('enrollments', function ($query) use ($occurrence, $sessionDate): void {
                $query->where('class_id', $occurrence->class_id)
                    ->whereIn('status', ['active', 'completed', 'transferred'])
                    ->whereDate('start_date', '<=', $sessionDate)
                    ->where(function ($query) use ($sessionDate): void {
                        $query->whereNull('end_date')
                            ->orWhereDate('end_date', '>=', $sessionDate);
                    });
            })
            ->orderBy('full_name')
            ->orderBy('id')
            ->get();
    }

    /**
     * Save draft attendance rows without submitting them.
     *
     * @param  array<int|string, array{status: string, notes?: ?string}>  $entries
     * @return Collection<int, StudentAttendance>
     */
    public function saveDraft(ScheduleOccurrence $occurrence, array $entries, User $actor): Collection
    {
        return DB::transaction(function () use ($occurrence, $entries, $actor): Collection {
            $occurrence = $this->lockedOccurrence($occurrence);
            $this->ensureEditable($occurrence);

            $roster = $this->rosterFor($occurrence);
            $validatedEntries = $this->entriesForRoster($roster, $entries);
            $this->removeStaleDraftRows($occurrence, $roster);

            $saved = new Collection;

            foreach ($roster as $student) {
                $entry = $validatedEntries[$student->id];

                $saved->push(StudentAttendance::query()->updateOrCreate(
                    [
                        'schedule_occurrence_id' => $occurrence->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'status' => $entry['status'],
                        'notes' => $entry['notes'],
                        'recorded_by' => $actor->id,
                    ]
                ));
            }

            return $saved;
        });
    }

    /**
     * Submit attendance for an occurrence atomically and lock further normal editing.
     *
     * @param  array<int|string, array{status: string, notes?: ?string}>  $entries
     * @return array{occurrence: ScheduleOccurrence, attendances: Collection<int, StudentAttendance>, counts: array<string, int>}
     */
    public function submit(
        ScheduleOccurrence $occurrence,
        array $entries,
        User $actor,
        ?Request $request = null
    ): array {
        return DB::transaction(function () use ($occurrence, $entries, $actor, $request): array {
            $occurrence = $this->lockedOccurrence($occurrence);
            $this->ensureEditable($occurrence);

            $roster = $this->rosterFor($occurrence);
            $validatedEntries = $this->entriesForRoster($roster, $entries);
            $this->removeStaleDraftRows($occurrence, $roster);

            $submittedAt = now();
            $saved = new Collection;
            $counts = array_fill_keys(StudentAttendance::STATUSES, 0);

            foreach ($roster as $student) {
                $entry = $validatedEntries[$student->id];
                $counts[$entry['status']]++;

                $saved->push(StudentAttendance::query()->updateOrCreate(
                    [
                        'schedule_occurrence_id' => $occurrence->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'status' => $entry['status'],
                        'notes' => $entry['notes'],
                        'recorded_by' => $actor->id,
                        'submitted_at' => $submittedAt,
                    ]
                ));
            }

            $oldStatus = $occurrence->status;
            $occurrence->update(['status' => 'completed']);

            $this->auditLogger->log(
                $actor,
                'student_attendance.submitted',
                'schedule_occurrence',
                $occurrence->id,
                ['status' => $oldStatus],
                [
                    'status' => 'completed',
                    'student_count' => $roster->count(),
                    'status_counts' => $counts,
                    'session_date' => $occurrence->session_date?->toDateString(),
                    'class_id' => $occurrence->class_id,
                    'subject_id' => $occurrence->subject_id,
                    'submitted_at' => $submittedAt->toDateTimeString(),
                ],
                $request
            );

            return [
                'occurrence' => $occurrence->refresh(),
                'attendances' => $saved,
                'counts' => $counts,
            ];
        });
    }

    /** Ensure the occurrence can still be attended normally. */
    public function ensureEditable(ScheduleOccurrence $occurrence): void
    {
        if ($occurrence->status === 'cancelled') {
            throw ValidationException::withMessages([
                'attendance' => 'Sesi yang dibatalkan tidak dapat diabsen.',
            ]);
        }

        $hasSubmitted = StudentAttendance::query()
            ->where('schedule_occurrence_id', $occurrence->id)
            ->whereNotNull('submitted_at')
            ->exists();

        if ($occurrence->status === 'completed' || $hasSubmitted) {
            throw ValidationException::withMessages([
                'attendance' => 'Absensi sesi ini sudah dikirim dan tidak dapat ditimpa. Gunakan alur koreksi absensi.',
            ]);
        }

        if ($occurrence->status !== 'scheduled') {
            throw ValidationException::withMessages([
                'attendance' => 'Status sesi tidak mengizinkan pencatatan absensi.',
            ]);
        }
    }

    /** Fetch the occurrence inside the current transaction. */
    private function lockedOccurrence(ScheduleOccurrence $occurrence): ScheduleOccurrence
    {
        return ScheduleOccurrence::query()
            ->lockForUpdate()
            ->findOrFail($occurrence->getKey());
    }

    /**
     * Normalize entries keyed by student id and ensure they exactly match the roster.
     *
     * @param  Collection<int, Student>  $roster
     * @param  array<int|string, array{status: string, notes?: ?string}>  $entries
     * @return array<int, array{status: string, notes: ?string}>
     */
    private function entriesForRoster(Collection $roster, array $entries): array
    {
        $rosterIds = $roster->pluck('id')->map(fn (int $id): int => $id)->all();
        $entryIds = array_map('intval', array_keys($entries));
        sort($rosterIds);
        sort($entryIds);

        if ($rosterIds === []) {
            throw ValidationException::withMessages([
                'students' => 'Belum ada siswa dengan enrollment yang berlaku pada tanggal sesi ini.',
            ]);
        }

        if ($rosterIds !== $entryIds) {
            throw ValidationException::withMessages([
                'students' => 'Daftar siswa tidak sesuai dengan enrollment yang berlaku pada tanggal sesi ini.',
            ]);
        }

        $normalizedEntries = [];

        foreach ($rosterIds as $studentId) {
            $entry = $entries[$studentId] ?? $entries[(string) $studentId] ?? null;
            $status = is_array($entry) ? (string) ($entry['status'] ?? '') : '';

            if (! in_array($status, StudentAttendance::STATUSES, true)) {
                throw ValidationException::withMessages([
                    "students.{$studentId}.status" => 'Status kehadiran tidak valid.',
                ]);
            }

            $normalizedEntries[$studentId] = [
                'status' => $status,
                'notes' => $this->normalizeNotes(is_array($entry) ? ($entry['notes'] ?? null) : null),
            ];
        }

        return $normalizedEntries;
    }

    /**
     * Remove draft rows for students that are no longer effective in this class.
     *
     * @param  Collection<int, Student>  $roster
     */
    private function removeStaleDraftRows(ScheduleOccurrence $occurrence, Collection $roster): void
    {
        StudentAttendance::query()
            ->where('schedule_occurrence_id', $occurrence->id)
            ->whereNull('submitted_at')
            ->whereNotIn('student_id', $roster->pluck('id')->all())
            ->delete();
    }

    /** Normalize optional notes to null when blank. */
    private function normalizeNotes(mixed $notes): ?string
    {
        $trimmed = trim((string) $notes);

        return $trimmed === '' ? null : $trimmed;
    }
}
