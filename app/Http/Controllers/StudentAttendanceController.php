<?php

namespace App\Http\Controllers;

use App\Models\ScheduleOccurrence;
use App\Models\SchoolDay;
use App\Models\StudentAttendance;
use App\Services\StudentAttendanceService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentAttendanceController extends Controller
{
    public function __construct(private readonly StudentAttendanceService $attendanceService) {}

    /** Display today's sessions available for attendance for the signed-in user. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.student-attendances'), 403);

        $today = CarbonImmutable::now()->startOfDay();
        $teacher = $request->user()?->teacher;
        $viewAll = Gate::allows('view-all.student-attendances');

        $occurrences = collect();

        if ($viewAll || $teacher !== null) {
            $occurrences = ScheduleOccurrence::query()
                ->with(['schoolClass', 'subject', 'classroom', 'teacher', 'attendances'])
                ->whereDate('session_date', $today->toDateString())
                ->when(! $viewAll, fn ($query) => $query->where('teacher_id', $teacher?->id))
                ->orderBy('start_at')
                ->orderBy('id')
                ->get();
        }

        return view('student_attendances.index', [
            'occurrences' => $occurrences,
            'date' => $today,
            'dayName' => SchoolDay::DAY_NAMES[$today->dayOfWeekIso] ?? $today->format('l'),
            'teacher' => $teacher,
            'viewAll' => $viewAll,
        ]);
    }

    /** Display the attendance entry form for one occurrence. */
    public function entry(Request $request, ScheduleOccurrence $scheduleOccurrence): View
    {
        abort_unless(Gate::allows('view.student-attendances'), 403);
        $this->authorizeOccurrence($request, $scheduleOccurrence);

        $scheduleOccurrence->load([
            'schoolClass',
            'subject',
            'classroom',
            'teacher',
            'schedule.scheduleVersion.scheduleConfig',
        ]);

        $roster = $this->attendanceService->rosterFor($scheduleOccurrence);
        $existing = $scheduleOccurrence->attendances()->get()->keyBy('student_id');

        $submitted = $scheduleOccurrence->status === 'completed'
            || $existing->contains(fn (StudentAttendance $attendance): bool => $attendance->isSubmitted());

        $canRecord = Gate::allows('record.student-attendances')
            && $this->canManageOccurrence($request, $scheduleOccurrence)
            && $scheduleOccurrence->status === 'scheduled'
            && ! $submitted;

        return view('student_attendances.entry', [
            'occurrence' => $scheduleOccurrence,
            'roster' => $roster,
            'existing' => $existing,
            'submitted' => $submitted,
            'canRecord' => $canRecord,
            'canSubmit' => $canRecord && Gate::allows('submit.student-attendances'),
        ]);
    }

    /** Save attendance as a draft without locking the session. */
    public function draft(Request $request, ScheduleOccurrence $scheduleOccurrence): RedirectResponse
    {
        abort_unless(Gate::allows('record.student-attendances'), 403);
        $this->authorizeOccurrence($request, $scheduleOccurrence, requireManage: true);

        $entries = $this->validateEntries($request, $scheduleOccurrence);

        $this->attendanceService->saveDraft($scheduleOccurrence, $entries, $request->user());

        return redirect()
            ->route('student-attendances.entry', $scheduleOccurrence)
            ->with('success', 'Draft absensi berhasil disimpan.');
    }

    /** Submit and lock attendance for the occurrence. */
    public function submit(Request $request, ScheduleOccurrence $scheduleOccurrence): RedirectResponse
    {
        abort_unless(Gate::allows('submit.student-attendances'), 403);
        $this->authorizeOccurrence($request, $scheduleOccurrence, requireManage: true);

        $entries = $this->validateEntries($request, $scheduleOccurrence);

        $result = $this->attendanceService->submit(
            $scheduleOccurrence,
            $entries,
            $request->user(),
            $request
        );

        return redirect()
            ->route('student-attendances.entry', $result['occurrence'])
            ->with('success', 'Absensi sesi berhasil dikirim dan dikunci.');
    }

    /**
     * Validate the roster-keyed attendance payload.
     *
     * @return array<int|string, array{status: string, notes?: ?string}>
     */
    private function validateEntries(Request $request, ScheduleOccurrence $occurrence): array
    {
        $rosterIds = $this->attendanceService->rosterFor($occurrence)
            ->pluck('id')
            ->map(fn (int $id): int => $id)
            ->all();

        $rules = [
            'students' => [
                'required',
                'array',
                function (string $attribute, mixed $value, \Closure $fail) use ($rosterIds): void {
                    $expectedIds = $rosterIds;
                    $submittedIds = array_map('intval', array_keys(is_array($value) ? $value : []));
                    sort($expectedIds);
                    sort($submittedIds);

                    if ($expectedIds === []) {
                        $fail('Belum ada siswa dengan enrollment yang berlaku pada tanggal sesi ini.');
                    } elseif ($expectedIds !== $submittedIds) {
                        $fail('Daftar siswa tidak sesuai dengan enrollment yang berlaku pada tanggal sesi ini.');
                    }
                },
            ],
        ];

        foreach ($rosterIds as $studentId) {
            $rules["students.{$studentId}.status"] = [
                'required',
                'string',
                Rule::in(StudentAttendance::STATUSES),
            ];
            $rules["students.{$studentId}.notes"] = ['nullable', 'string', 'max:500'];
        }

        return $request->validate($rules, [
            'students.required' => 'Daftar hadir siswa wajib diisi.',
            'students.*.status.required' => 'Status kehadiran setiap siswa wajib dipilih.',
            'students.*.status.in' => 'Status kehadiran tidak valid.',
            'students.*.notes.max' => 'Catatan maksimal 500 karakter.',
        ])['students'];
    }

    /** Ensure the user may view or manage this occurrence's attendance. */
    private function authorizeOccurrence(Request $request, ScheduleOccurrence $occurrence, bool $requireManage = false): void
    {
        $teacher = $request->user()?->teacher;

        if ($teacher !== null && (int) $occurrence->teacher_id === (int) $teacher->id) {
            return;
        }

        $viewAll = Gate::allows('view-all.student-attendances');

        if ($viewAll && (! $requireManage || Gate::allows('record.student-attendances'))) {
            return;
        }

        abort(403);
    }

    /** Determine whether the user holds management access over this occurrence. */
    private function canManageOccurrence(Request $request, ScheduleOccurrence $occurrence): bool
    {
        $teacher = $request->user()?->teacher;

        if ($teacher !== null && (int) $occurrence->teacher_id === (int) $teacher->id) {
            return true;
        }

        return Gate::allows('view-all.student-attendances');
    }
}
