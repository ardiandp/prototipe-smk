<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherAssignmentController extends Controller
{
    /** Display a searchable, filterable list of teaching assignments and workload summary. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.teacher-assignments'), 403);

        $filters = [
            'search' => trim((string) $request->query('q')),
            'status' => $request->query('status'),
            'academic_year_id' => $request->query('academic_year_id'),
            'semester_id' => $request->query('semester_id'),
            'class_id' => $request->query('class_id'),
            'teacher_id' => $request->query('teacher_id'),
            'subject_id' => $request->query('subject_id'),
        ];

        $assignments = $this->assignmentQuery($filters, true)
            ->with(['teacher', 'subject', 'schoolClass.competency', 'schoolClass.educationLevel', 'academicYear', 'semester'])
            ->orderByDesc('academic_year_id')
            ->orderBy('class_id')
            ->orderBy('subject_id')
            ->orderBy('id')
            ->get();

        $workloadSummary = $this->workloadSummary($filters);

        return view('teacher_assignments.index', [
            'assignments' => $assignments,
            'workloadSummary' => $workloadSummary,
            'search' => $filters['search'],
            'status' => $filters['status'],
            'academicYearId' => $filters['academic_year_id'],
            'semesterId' => $filters['semester_id'],
            'classId' => $filters['class_id'],
            'teacherId' => $filters['teacher_id'],
            'subjectId' => $filters['subject_id'],
            'academicYears' => $this->academicYears(),
            'semesters' => $this->semesters(),
            'classes' => $this->classes(),
            'teachers' => Teacher::query()->orderBy('full_name')->get(),
            'subjects' => Subject::query()->orderBy('code')->get(),
        ]);
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.teacher-assignments'), 403);

        return view('teacher_assignments.create', $this->formData());
    }

    /** Store a new teaching assignment. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.teacher-assignments'), 403);

        TeacherAssignment::create($this->validateAssignment($request));

        return redirect()->route('teacher-assignments.index')
            ->with('success', 'Penugasan guru berhasil ditambahkan.');
    }

    /** Show the specified assignment and the teacher's workload summary. */
    public function show(TeacherAssignment $teacherAssignment): View
    {
        abort_unless(Gate::allows('view.teacher-assignments'), 403);

        $teacherAssignment->load([
            'teacher',
            'subject',
            'schoolClass.competency',
            'schoolClass.educationLevel',
            'academicYear',
            'semester',
        ]);

        $activeAssignments = TeacherAssignment::query()
            ->with(['subject', 'schoolClass', 'academicYear', 'semester'])
            ->where('teacher_id', $teacherAssignment->teacher_id)
            ->where('status', 'active')
            ->orderByDesc('academic_year_id')
            ->orderBy('class_id')
            ->orderBy('subject_id')
            ->get();

        $periodAssignments = $activeAssignments
            ->where('academic_year_id', $teacherAssignment->academic_year_id)
            ->where('semester_id', $teacherAssignment->semester_id);

        return view('teacher_assignments.show', [
            'assignment' => $teacherAssignment,
            'activeAssignments' => $activeAssignments,
            'periodWorkloadCount' => $periodAssignments->count(),
            'periodWorkloadHours' => $periodAssignments->sum('allocated_hours'),
            'totalActiveWorkloadHours' => $activeAssignments->sum('allocated_hours'),
        ]);
    }

    /** Show the edit form. */
    public function edit(TeacherAssignment $teacherAssignment): View
    {
        abort_unless(Gate::allows('update.teacher-assignments'), 403);

        $teacherAssignment->load(['teacher', 'subject', 'schoolClass']);

        return view('teacher_assignments.edit', $this->formData($teacherAssignment) + [
            'assignment' => $teacherAssignment,
        ]);
    }

    /** Update the specified teaching assignment. */
    public function update(Request $request, TeacherAssignment $teacherAssignment): RedirectResponse
    {
        abort_unless(Gate::allows('update.teacher-assignments'), 403);

        $teacherAssignment->update($this->validateAssignment($request, $teacherAssignment));

        return redirect()->route('teacher-assignments.index')
            ->with('success', 'Penugasan guru berhasil diperbarui.');
    }

    /** Remove the specified teaching assignment. */
    public function destroy(TeacherAssignment $teacherAssignment): RedirectResponse
    {
        abort_unless(Gate::allows('delete.teacher-assignments'), 403);

        if ($teacherAssignment->schedules()->exists()) {
            return back()->withErrors([
                'teacher_assignment' => 'Penugasan guru masih direferensikan oleh jadwal mingguan dan tidak dapat dihapus. Hapus jadwal terkait terlebih dahulu.',
            ]);
        }

        $teacherAssignment->delete();

        return redirect()->route('teacher-assignments.index')
            ->with('success', 'Penugasan guru berhasil dihapus.');
    }

    /**
     * Validate an assignment payload, period consistency, active references and duplicates.
     *
     * @return array<string, mixed>
     */
    private function validateAssignment(Request $request, ?TeacherAssignment $assignment = null): array
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'semester_id' => ['required', 'integer', 'exists:semesters,id'],
            'allocated_hours' => ['required', 'integer', 'min:1', 'max:40'],
            'status' => ['required', 'string', Rule::in(TeacherAssignment::STATUSES)],
        ]);

        $this->ensureSemesterMatchesAcademicYear($validated);
        $this->ensureReferencesAreActive($validated, $assignment);

        if ($validated['status'] === 'active') {
            $this->ensureNoDuplicateActiveAssignment($validated, $assignment);
        }

        return $validated;
    }

    /**
     * Ensure the selected semester belongs to the selected academic year.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureSemesterMatchesAcademicYear(array $data): void
    {
        $semester = Semester::query()->find($data['semester_id']);

        if (! $semester || (int) $semester->academic_year_id !== (int) $data['academic_year_id']) {
            throw ValidationException::withMessages([
                'semester_id' => 'Semester yang dipilih tidak sesuai dengan tahun ajaran yang dipilih.',
            ]);
        }
    }

    /**
     * Ensure newly selected or activated teacher, subject and class references are active.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureReferencesAreActive(array $data, ?TeacherAssignment $assignment = null): void
    {
        $errors = [];

        $teacher = Teacher::query()->find($data['teacher_id']);
        $teacherChanged = $assignment === null || (int) $data['teacher_id'] !== (int) $assignment->teacher_id;
        $activated = $assignment !== null && $data['status'] === 'active' && $assignment->status !== 'active';

        if (! $teacher || (($teacherChanged || $activated || $assignment === null) && $teacher->status !== 'active')) {
            $errors['teacher_id'] = 'Guru yang dipilih tidak aktif dan tidak dapat menerima penugasan mengajar.';
        }

        $subject = Subject::query()->find($data['subject_id']);
        $subjectChanged = $assignment === null || (int) $data['subject_id'] !== (int) $assignment->subject_id;

        if (! $subject || (($subjectChanged || $activated || $assignment === null) && ! $subject->status)) {
            $errors['subject_id'] = 'Mata pelajaran yang dipilih tidak aktif dan tidak dapat ditugaskan.';
        }

        $schoolClass = SchoolClass::query()->find($data['class_id']);
        $classChanged = $assignment === null || (int) $data['class_id'] !== (int) $assignment->class_id;

        if (! $schoolClass || (($classChanged || $activated || $assignment === null) && ! $schoolClass->status)) {
            $errors['class_id'] = 'Kelas yang dipilih tidak aktif dan tidak dapat menerima penugasan guru.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Prevent duplicate active assignments for the same teacher, subject, class and period.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureNoDuplicateActiveAssignment(array $data, ?TeacherAssignment $ignore = null): void
    {
        $duplicate = TeacherAssignment::query()
            ->where('teacher_id', $data['teacher_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('class_id', $data['class_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->where('semester_id', $data['semester_id'])
            ->where('status', 'active')
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'subject_id' => 'Guru sudah memiliki penugasan aktif untuk mata pelajaran dan kelas ini pada periode yang dipilih.',
            ]);
        }
    }

    /**
     * Build shared form data with workload summary for the right-hand panel.
     *
     * @return array<string, mixed>
     */
    private function formData(?TeacherAssignment $assignment = null): array
    {
        $teachers = Teacher::query()
            ->where(function ($query) use ($assignment): void {
                $query->where('status', 'active');

                if ($assignment !== null) {
                    $query->orWhereKey($assignment->teacher_id);
                }
            })
            ->orderBy('full_name')
            ->get();

        $subjects = Subject::query()
            ->where(function ($query) use ($assignment): void {
                $query->where('status', true);

                if ($assignment !== null) {
                    $query->orWhereKey($assignment->subject_id);
                }
            })
            ->orderBy('code')
            ->get();

        $classes = SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->where(function ($query) use ($assignment): void {
                $query->where('status', true);

                if ($assignment !== null) {
                    $query->orWhereKey($assignment->class_id);
                }
            })
            ->orderBy('name')
            ->get();

        return [
            'teachers' => $teachers,
            'subjects' => $subjects,
            'classes' => $classes,
            'academicYears' => $this->academicYears(),
            'semesters' => $this->semesters(),
            'workloadSummary' => $this->workloadSummary([]),
        ];
    }

    /**
     * Apply index filters to a teaching assignment query.
     *
     * @param  array<string, mixed>  $filters
     */
    private function assignmentQuery(array $filters, bool $includeStatus = true): Builder
    {
        $search = (string) ($filters['search'] ?? '');

        return TeacherAssignment::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('teacher', function ($teacherQuery) use ($search): void {
                        $teacherQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    })->orWhereHas('subject', function ($subjectQuery) use ($search): void {
                        $subjectQuery->where('code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    })->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(
                ($filters['academic_year_id'] ?? null) !== null && $filters['academic_year_id'] !== '',
                fn ($query) => $query->where('academic_year_id', $filters['academic_year_id'])
            )
            ->when(
                ($filters['semester_id'] ?? null) !== null && $filters['semester_id'] !== '',
                fn ($query) => $query->where('semester_id', $filters['semester_id'])
            )
            ->when(
                ($filters['class_id'] ?? null) !== null && $filters['class_id'] !== '',
                fn ($query) => $query->where('class_id', $filters['class_id'])
            )
            ->when(
                ($filters['teacher_id'] ?? null) !== null && $filters['teacher_id'] !== '',
                fn ($query) => $query->where('teacher_id', $filters['teacher_id'])
            )
            ->when(
                ($filters['subject_id'] ?? null) !== null && $filters['subject_id'] !== '',
                fn ($query) => $query->where('subject_id', $filters['subject_id'])
            )
            ->when(
                $includeStatus && in_array($filters['status'] ?? null, TeacherAssignment::STATUSES, true),
                fn ($query) => $query->where('status', $filters['status'])
            );
    }

    /**
     * Summarize active workload per teacher for the current filter scope.
     *
     * @param  array<string, mixed>  $filters
     * @return SupportCollection<int, array{teacher: Teacher|null, assignments_count: int, total_hours: int}>
     */
    private function workloadSummary(array $filters): SupportCollection
    {
        $rows = $this->assignmentQuery($filters, false)
            ->where('status', 'active')
            ->selectRaw('teacher_id, count(*) as assignments_count, sum(allocated_hours) as total_hours')
            ->groupBy('teacher_id')
            ->get();

        $teachers = Teacher::query()
            ->whereIn('id', $rows->pluck('teacher_id'))
            ->get()
            ->keyBy('id');

        return $rows
            ->map(fn ($row): array => [
                'teacher' => $teachers->get($row->teacher_id),
                'assignments_count' => (int) $row->assignments_count,
                'total_hours' => (int) $row->total_hours,
            ])
            ->sortByDesc(fn (array $row): int => $row['total_hours'])
            ->values();
    }

    /** @return Collection<int, AcademicYear> */
    private function academicYears(): Collection
    {
        return AcademicYear::query()->orderByDesc('start_date')->get();
    }

    /** @return Collection<int, Semester> */
    private function semesters(): Collection
    {
        return Semester::query()
            ->with('academicYear')
            ->orderByDesc('start_date')
            ->get();
    }

    /** @return Collection<int, SchoolClass> */
    private function classes(): Collection
    {
        return SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->orderBy('name')
            ->get();
    }
}
