<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Schedule;
use App\Models\ScheduleVersion;
use App\Models\SchoolClass;
use App\Models\SchoolDay;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Services\ScheduleValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(private readonly ScheduleValidator $scheduleValidator) {}

    /** Display the weekly schedule grid with version, day and resource filters. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.schedules'), 403);

        $filters = [
            'search' => trim((string) $request->query('q')),
            'schedule_version_id' => $request->query('schedule_version_id'),
            'class_id' => $request->query('class_id'),
            'teacher_id' => $request->query('teacher_id'),
            'classroom_id' => $request->query('classroom_id'),
            'day_of_week' => $request->query('day_of_week'),
        ];

        $scheduleVersions = $this->scheduleVersions();
        $selectedVersion = $this->resolveSelectedVersion($scheduleVersions, $filters['schedule_version_id']);
        $selectedVersionId = $selectedVersion?->id;

        $schedules = Schedule::query()
            ->with([
                'scheduleVersion.scheduleConfig.academicYear',
                'scheduleVersion.scheduleConfig.semester',
                'teacherAssignment',
                'schoolClass',
                'teacher',
                'subject',
                'classroom',
                'startPeriodSlot',
                'endPeriodSlot',
            ])
            ->when(
                $selectedVersionId !== null,
                fn ($query) => $query->where('schedule_version_id', $selectedVersionId),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->when(filled($filters['class_id']), fn ($query) => $query->where('class_id', $filters['class_id']))
            ->when(filled($filters['teacher_id']), fn ($query) => $query->where('teacher_id', $filters['teacher_id']))
            ->when(filled($filters['classroom_id']), fn ($query) => $query->where('classroom_id', $filters['classroom_id']))
            ->when(
                in_array((string) $filters['day_of_week'], ['1', '2', '3', '4', '5', '6', '7'], true),
                fn ($query) => $query->where('day_of_week', $filters['day_of_week'])
            )
            ->when($filters['search'] !== '', function ($query) use ($filters): void {
                $search = $filters['search'];

                $query->where(function ($query) use ($search): void {
                    $query->whereHas('subject', function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })->orWhereHas('schoolClass', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('teacher', function ($query) use ($search): void {
                            $query->where('full_name', 'like', "%{$search}%")
                                ->orWhere('employee_number', 'like', "%{$search}%");
                        })
                        ->orWhereHas('classroom', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('day_of_week')
            ->orderBy('id')
            ->get()
            ->sortBy(fn (Schedule $schedule): string => sprintf(
                '%d-%03d-%03d-%06d',
                $schedule->day_of_week,
                $schedule->startPeriodSlot?->period_number ?? 0,
                $schedule->endPeriodSlot?->period_number ?? 0,
                $schedule->id
            ))
            ->values();

        $schedulesByCell = $schedules->groupBy(
            fn (Schedule $schedule): string => $schedule->day_of_week.'-'.($schedule->startPeriodSlot?->period_number ?? 0)
        );

        $days = $this->days();
        $periodSlots = PeriodSlot::query()
            ->active()
            ->orderBy('period_number')
            ->get();

        return view('schedules.index', $this->formOptions() + [
            'schedules' => $schedules,
            'schedulesByCell' => $schedulesByCell,
            'periodSlots' => $periodSlots,
            'days' => $days,
            'scheduleVersions' => $scheduleVersions,
            'selectedVersion' => $selectedVersion,
            'selectedVersionId' => $selectedVersionId,
            'search' => $filters['search'],
            'classId' => $filters['class_id'],
            'teacherId' => $filters['teacher_id'],
            'classroomId' => $filters['classroom_id'],
            'dayOfWeek' => $filters['day_of_week'],
        ]);
    }

    /** Show the create schedule form. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('create.schedules'), 403);

        $options = $this->formOptions();
        $options['scheduleVersions'] = $options['scheduleVersions']
            ->where('status', 'draft')
            ->values();
        $selectedVersionId = old(
            'schedule_version_id',
            $request->query('schedule_version_id', $options['scheduleVersions']->first()?->id)
        );

        return view('schedules.create', $options + [
            'selectedVersionId' => $selectedVersionId,
        ]);
    }

    /** Store a new draft schedule entry after overlap and slot validation. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.schedules'), 403);

        $validated = $request->validate($this->scheduleRules() + [
            'schedule_version_id' => ['required', 'integer', 'exists:schedule_versions,id'],
        ]);

        $scheduleVersion = ScheduleVersion::query()
            ->with('scheduleConfig')
            ->findOrFail($validated['schedule_version_id']);

        if ($scheduleVersion->status !== 'draft') {
            throw ValidationException::withMessages([
                'schedule_version_id' => 'Jadwal hanya dapat ditambahkan pada versi berstatus Draft.',
            ]);
        }

        $data = $this->buildPayload($scheduleVersion, $validated);
        Schedule::query()->create($data);

        return redirect()
            ->route('schedules.index', ['schedule_version_id' => $scheduleVersion->id])
            ->with('success', 'Jadwal mingguan berhasil ditambahkan.');
    }

    /** Show the edit schedule form. */
    public function edit(Schedule $schedule): View|RedirectResponse
    {
        abort_unless(Gate::allows('update.schedules'), 403);

        $schedule->load([
            'scheduleVersion.scheduleConfig.academicYear',
            'scheduleVersion.scheduleConfig.semester',
            'teacherAssignment',
            'schoolClass',
            'teacher',
            'subject',
            'classroom',
            'startPeriodSlot',
            'endPeriodSlot',
        ]);

        if ($schedule->scheduleVersion && $schedule->scheduleVersion->status !== 'draft') {
            return redirect()
                ->route('schedules.index', ['schedule_version_id' => $schedule->schedule_version_id])
                ->withErrors(['schedule_version' => 'Jadwal hanya dapat diubah pada versi berstatus Draft.']);
        }

        return view('schedules.edit', $this->formOptions() + [
            'schedule' => $schedule,
            'selectedVersionId' => $schedule->schedule_version_id,
        ]);
    }

    /** Update a draft schedule entry after overlap and slot validation. */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        abort_unless(Gate::allows('update.schedules'), 403);

        $schedule->load('scheduleVersion.scheduleConfig');
        $scheduleVersion = $schedule->scheduleVersion;

        if (! $scheduleVersion) {
            return back()->withErrors([
                'schedule_version_id' => 'Versi jadwal untuk entri ini tidak ditemukan.',
            ]);
        }

        if ($scheduleVersion->status !== 'draft') {
            return back()->withErrors([
                'schedule_version' => 'Jadwal hanya dapat diubah pada versi berstatus Draft.',
            ]);
        }

        $validated = $request->validate($this->scheduleRules());
        $data = $this->buildPayload($scheduleVersion, $validated, $schedule);
        $schedule->update($data);

        return redirect()
            ->route('schedules.index', ['schedule_version_id' => $schedule->schedule_version_id])
            ->with('success', 'Jadwal mingguan berhasil diperbarui.');
    }

    /** Remove a schedule entry. */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        abort_unless(Gate::allows('delete.schedules'), 403);

        $schedule->load('scheduleVersion');

        if ($schedule->scheduleVersion && $schedule->scheduleVersion->status !== 'draft') {
            return back()->withErrors([
                'schedule_version' => 'Jadwal hanya dapat dihapus pada versi berstatus Draft.',
            ]);
        }

        $scheduleVersionId = $schedule->schedule_version_id;
        $schedule->delete();

        return redirect()
            ->route('schedules.index', ['schedule_version_id' => $scheduleVersionId])
            ->with('success', 'Jadwal mingguan berhasil dihapus.');
    }

    /** Display detected teacher/class/room conflicts for a schedule version. */
    public function conflicts(Request $request): View
    {
        abort_unless(Gate::allows('view.schedules'), 403);

        $scheduleVersions = $this->scheduleVersions();
        $selectedVersion = $this->resolveSelectedVersion($scheduleVersions, $request->query('schedule_version_id'));
        $conflicts = $selectedVersion
            ? $this->scheduleValidator->detectConflicts($selectedVersion->id)
            : [];

        return view('schedules.conflicts', [
            'scheduleVersions' => $scheduleVersions,
            'selectedVersion' => $selectedVersion,
            'selectedVersionId' => $selectedVersion?->id,
            'conflicts' => $conflicts,
        ]);
    }

    /**
     * Return request validation rules shared by store and update.
     *
     * @return array<string, array<int, string>>
     */
    private function scheduleRules(): array
    {
        return [
            'teacher_assignment_id' => ['required', 'integer', 'exists:teacher_assignments,id'],
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_period_slot_id' => ['required', 'integer', 'exists:period_slots,id'],
            'end_period_slot_id' => ['required', 'integer', 'exists:period_slots,id'],
        ];
    }

    /**
     * Apply domain rules and build the persisted payload from validated request data.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(ScheduleVersion $scheduleVersion, array $validated, ?Schedule $schedule = null): array
    {
        $scheduleVersion->loadMissing('scheduleConfig');
        $config = $scheduleVersion->scheduleConfig;
        $assignment = TeacherAssignment::query()->find($validated['teacher_assignment_id']);

        if (! $assignment) {
            throw ValidationException::withMessages([
                'teacher_assignment_id' => 'Penugasan guru yang dipilih tidak ditemukan.',
            ]);
        }

        $errors = [];

        if (! $config) {
            $errors['schedule_version_id'] = 'Konfigurasi jadwal untuk versi ini tidak ditemukan.';
        } elseif ((int) $assignment->academic_year_id !== (int) $config->academic_year_id
            || (int) $assignment->semester_id !== (int) $config->semester_id) {
            $errors['teacher_assignment_id'] = 'Penugasan guru harus sesuai dengan tahun ajaran dan semester pada versi jadwal.';
        } elseif ($assignment->status !== 'active') {
            $errors['teacher_assignment_id'] = 'Penugasan guru yang dipilih tidak aktif.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $data = [
            'schedule_version_id' => $scheduleVersion->id,
            'teacher_assignment_id' => $assignment->id,
            'class_id' => $assignment->class_id,
            'teacher_id' => $assignment->teacher_id,
            'subject_id' => $assignment->subject_id,
            'classroom_id' => (int) $validated['classroom_id'],
            'day_of_week' => (int) $validated['day_of_week'],
            'start_period_slot_id' => (int) $validated['start_period_slot_id'],
            'end_period_slot_id' => (int) $validated['end_period_slot_id'],
            'status' => $schedule?->status ?? 'draft',
        ];

        $this->scheduleValidator->assertScheduleValid($data, $schedule);

        return $data;
    }

    /**
     * Build shared options for filters and create/edit forms.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'scheduleVersions' => $this->scheduleVersions(),
            'teacherAssignments' => TeacherAssignment::query()
                ->with(['teacher', 'subject', 'schoolClass', 'academicYear', 'semester'])
                ->orderByRaw("case when status = 'active' then 0 else 1 end")
                ->orderBy('class_id')
                ->orderBy('subject_id')
                ->orderBy('teacher_id')
                ->get(),
            'classrooms' => Classroom::query()->orderBy('name')->get(),
            'periodSlots' => PeriodSlot::query()
                ->active()
                ->orderBy('period_number')
                ->get(),
            'days' => $this->days(),
            'classes' => SchoolClass::query()->orderBy('name')->get(),
            'teachers' => Teacher::query()->orderBy('full_name')->get(),
        ];
    }

    /** @return Collection<int, ScheduleVersion> */
    private function scheduleVersions(): Collection
    {
        return ScheduleVersion::query()
            ->with(['scheduleConfig.academicYear', 'scheduleConfig.semester'])
            ->orderByDesc('schedule_config_id')
            ->orderByDesc('version_number')
            ->get();
    }

    /** Resolve the requested version or fall back to the latest available version. */
    private function resolveSelectedVersion(Collection $versions, mixed $requestedId): ?ScheduleVersion
    {
        if (filled($requestedId)) {
            $matched = $versions->first(
                fn (ScheduleVersion $version): bool => (string) $version->id === (string) $requestedId
            );

            if ($matched !== null) {
                return $matched;
            }
        }

        return $versions->first();
    }

    /**
     * Return active school days keyed by day number, falling back to all known days.
     *
     * @return array<int, string>
     */
    private function days(): array
    {
        $days = SchoolDay::query()
            ->active()
            ->orderBy('sort_order')
            ->pluck('name', 'day_of_week')
            ->all();

        return $days !== [] ? $days : SchoolDay::DAY_NAMES;
    }
}
