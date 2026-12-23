<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassHomeroomAssignment;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HomeroomAssignmentController extends Controller
{
    /** Display a searchable, filterable list of homeroom assignments. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.homeroom-assignments'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $academicYearId = $request->query('academic_year_id');
        $classId = $request->query('class_id');
        $teacherId = $request->query('teacher_id');

        $assignments = ClassHomeroomAssignment::query()
            ->with(['teacher', 'schoolClass.competency', 'schoolClass.educationLevel', 'academicYear'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('teacher', function ($teacherQuery) use ($search): void {
                        $teacherQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    })->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($academicYearId !== null && $academicYearId !== '', fn ($query) => $query->where('academic_year_id', $academicYearId))
            ->when($classId !== null && $classId !== '', fn ($query) => $query->where('class_id', $classId))
            ->when($teacherId !== null && $teacherId !== '', fn ($query) => $query->where('teacher_id', $teacherId))
            ->when(in_array($status, ClassHomeroomAssignment::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('homeroom_assignments.index', [
            'assignments' => $assignments,
            'search' => $search,
            'status' => $status,
            'academicYearId' => $academicYearId,
            'classId' => $classId,
            'teacherId' => $teacherId,
            'academicYears' => $this->academicYears(),
            'classes' => $this->classesForFilter(),
            'teachers' => Teacher::query()->orderBy('full_name')->get(),
        ]);
    }

    /** Show the create form. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('create.homeroom-assignments'), 403);

        $selectedClassId = (string) old('class_id', $request->query('class_id', ''));
        $selectedAcademicYearId = (string) old('academic_year_id', $request->query('academic_year_id', ''));

        return view('homeroom_assignments.create', $this->formData(
            null,
            $selectedClassId,
            $selectedAcademicYearId
        ));
    }

    /** Store a new homeroom assignment. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.homeroom-assignments'), 403);

        ClassHomeroomAssignment::create($this->validateAssignment($request));

        return redirect()->route('homeroom-assignments.index')
            ->with('success', 'Penugasan wali kelas berhasil ditambahkan.');
    }

    /** Show the specified homeroom assignment and the class assignment history. */
    public function show(ClassHomeroomAssignment $homeroomAssignment): View
    {
        abort_unless(Gate::allows('view.homeroom-assignments'), 403);

        $homeroomAssignment->load([
            'teacher',
            'schoolClass.competency',
            'schoolClass.educationLevel',
            'academicYear',
        ]);

        $history = ClassHomeroomAssignment::query()
            ->with(['teacher', 'academicYear'])
            ->where('class_id', $homeroomAssignment->class_id)
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('homeroom_assignments.show', compact('homeroomAssignment', 'history'));
    }

    /** Show the edit form. */
    public function edit(ClassHomeroomAssignment $homeroomAssignment): View
    {
        abort_unless(Gate::allows('update.homeroom-assignments'), 403);

        $homeroomAssignment->load(['teacher', 'schoolClass']);

        return view('homeroom_assignments.edit', $this->formData(
            $homeroomAssignment,
            (string) old('class_id', $homeroomAssignment->class_id),
            (string) old('academic_year_id', $homeroomAssignment->academic_year_id)
        ) + ['homeroomAssignment' => $homeroomAssignment]);
    }

    /** Update the specified homeroom assignment. */
    public function update(Request $request, ClassHomeroomAssignment $homeroomAssignment): RedirectResponse
    {
        abort_unless(Gate::allows('update.homeroom-assignments'), 403);

        $homeroomAssignment->update($this->validateAssignment($request, $homeroomAssignment));

        return redirect()->route('homeroom-assignments.index')
            ->with('success', 'Penugasan wali kelas berhasil diperbarui.');
    }

    /** Remove the specified homeroom assignment. */
    public function destroy(ClassHomeroomAssignment $homeroomAssignment): RedirectResponse
    {
        abort_unless(Gate::allows('delete.homeroom-assignments'), 403);

        $homeroomAssignment->delete();

        return redirect()->route('homeroom-assignments.index')
            ->with('success', 'Penugasan wali kelas berhasil dihapus.');
    }

    /**
     * Validate an assignment payload, foreign keys and overlapping active assignments.
     *
     * @return array<string, mixed>
     */
    private function validateAssignment(Request $request, ?ClassHomeroomAssignment $assignment = null): array
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', Rule::in(ClassHomeroomAssignment::STATUSES)],
        ]);

        $validated['end_date'] = $validated['end_date'] ?? null;

        $this->ensureReferencesAreActive($validated, $assignment);

        if ($validated['status'] === 'active') {
            $this->ensureNoOverlappingAssignment($validated, $assignment);
        }

        return $validated;
    }

    /**
     * Ensure newly selected or active teacher/class references are active.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureReferencesAreActive(array $data, ?ClassHomeroomAssignment $assignment = null): void
    {
        $errors = [];

        $teacher = Teacher::query()->find($data['teacher_id']);
        $teacherChanged = $assignment === null || (int) $data['teacher_id'] !== (int) $assignment->teacher_id;
        $activated = $assignment !== null && $data['status'] === 'active' && $assignment->status !== 'active';

        if (! $teacher || (($teacherChanged || $activated || $assignment === null) && $teacher->status !== 'active')) {
            $errors['teacher_id'] = 'Guru yang dipilih tidak aktif dan tidak dapat ditugaskan sebagai wali kelas.';
        }

        $schoolClass = SchoolClass::query()->find($data['class_id']);
        $classChanged = $assignment === null || (int) $data['class_id'] !== (int) $assignment->class_id;

        if (! $schoolClass || (($classChanged || $activated || $assignment === null) && ! $schoolClass->status)) {
            $errors['class_id'] = 'Kelas yang dipilih tidak aktif dan tidak dapat menerima wali kelas.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Prevent overlapping active homeroom assignments for the same class or teacher in one academic year.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureNoOverlappingAssignment(array $data, ?ClassHomeroomAssignment $ignore = null): void
    {
        $startDate = Carbon::parse($data['start_date'])->toDateString();
        $endDate = isset($data['end_date']) && $data['end_date'] !== null
            ? Carbon::parse($data['end_date'])->toDateString()
            : null;

        $overlapping = ClassHomeroomAssignment::query()
            ->where('academic_year_id', $data['academic_year_id'])
            ->where('status', 'active')
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->whereDate('start_date', '<=', $endDate ?? '9999-12-31')
            ->where(function ($query) use ($startDate): void {
                $query->whereNull('end_date')->orWhereDate('end_date', '>=', $startDate);
            });

        if ((clone $overlapping)->where('class_id', $data['class_id'])->exists()) {
            throw ValidationException::withMessages([
                'class_id' => 'Kelas sudah memiliki wali kelas aktif yang beririsan pada tahun ajaran yang sama.',
            ]);
        }

        if ((clone $overlapping)->where('teacher_id', $data['teacher_id'])->exists()) {
            throw ValidationException::withMessages([
                'teacher_id' => 'Guru sudah menjadi wali kelas aktif pada kelas lain yang beririsan di tahun ajaran yang sama.',
            ]);
        }
    }

    /**
     * Build shared form data, including existing active assignments for warning display.
     *
     * @return array<string, mixed>
     */
    private function formData(
        ?ClassHomeroomAssignment $assignment = null,
        string $selectedClassId = '',
        string $selectedAcademicYearId = ''
    ): array {
        $teachers = Teacher::query()
            ->where(function ($query) use ($assignment): void {
                $query->where('status', 'active');

                if ($assignment !== null) {
                    $query->orWhereKey($assignment->teacher_id);
                }
            })
            ->orderBy('full_name')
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

        $existingAssignments = collect();

        if ($selectedClassId !== '') {
            $existingAssignments = ClassHomeroomAssignment::query()
                ->with(['teacher', 'academicYear'])
                ->where('class_id', $selectedClassId)
                ->where('status', 'active')
                ->when($selectedAcademicYearId !== '', fn ($query) => $query->where('academic_year_id', $selectedAcademicYearId))
                ->when($assignment !== null, fn ($query) => $query->whereKeyNot($assignment->getKey()))
                ->orderBy('start_date')
                ->get();
        }

        return [
            'teachers' => $teachers,
            'classes' => $classes,
            'academicYears' => $this->academicYears(),
            'existingAssignments' => $existingAssignments,
            'selectedClassId' => $selectedClassId,
            'selectedAcademicYearId' => $selectedAcademicYearId,
        ];
    }

    /** @return Collection<int, AcademicYear> */
    private function academicYears(): Collection
    {
        return AcademicYear::query()->orderByDesc('start_date')->get();
    }

    /** @return Collection<int, SchoolClass> */
    private function classesForFilter(): Collection
    {
        return SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->orderBy('name')
            ->get();
    }
}
