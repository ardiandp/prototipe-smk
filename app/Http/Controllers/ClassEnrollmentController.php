<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClassEnrollmentController extends Controller
{
    /** Display a searchable, filterable list of class enrollments. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.class-enrollments'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $academicYearId = $request->query('academic_year_id');
        $semesterId = $request->query('semester_id');
        $classId = $request->query('class_id');
        $studentId = $request->query('student_id');

        $enrollments = ClassEnrollment::query()
            ->with(['student', 'schoolClass.competency', 'schoolClass.educationLevel', 'academicYear', 'semester'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('student', function ($studentQuery) use ($search): void {
                        $studentQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%")
                            ->orWhere('nisn', 'like', "%{$search}%");
                    })->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($academicYearId !== null && $academicYearId !== '', fn ($query) => $query->where('academic_year_id', $academicYearId))
            ->when($semesterId !== null && $semesterId !== '', fn ($query) => $query->where('semester_id', $semesterId))
            ->when($classId !== null && $classId !== '', fn ($query) => $query->where('class_id', $classId))
            ->when($studentId !== null && $studentId !== '', fn ($query) => $query->where('student_id', $studentId))
            ->when(in_array($status, ClassEnrollment::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('class_enrollments.index', [
            'enrollments' => $enrollments,
            'search' => $search,
            'status' => $status,
            'academicYearId' => $academicYearId,
            'semesterId' => $semesterId,
            'classId' => $classId,
            'studentId' => $studentId,
            'academicYears' => $this->academicYears(),
            'semesters' => $this->semesters(),
            'classes' => $this->classesForFilter(),
            'students' => Student::query()->orderBy('full_name')->get(),
        ]);
    }

    /** Show the create form. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('create.class-enrollments'), 403);

        $selectedStudentId = (string) old('student_id', $request->query('student_id', ''));
        $selectedAcademicYearId = (string) old('academic_year_id', $request->query('academic_year_id', ''));

        return view('class_enrollments.create', $this->formData(
            null,
            $selectedStudentId,
            $selectedAcademicYearId
        ));
    }

    /** Store a new class enrollment. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.class-enrollments'), 403);

        $validated = $this->validateEnrollment($request);
        ClassEnrollment::create($validated);

        return redirect()->route('class-enrollments.index')
            ->with('success', 'Enrollment siswa berhasil ditambahkan.');
    }

    /** Show the specified enrollment and the student's enrollment history. */
    public function show(ClassEnrollment $classEnrollment): View
    {
        abort_unless(Gate::allows('view.class-enrollments'), 403);

        $classEnrollment->load([
            'student',
            'schoolClass.competency',
            'schoolClass.educationLevel',
            'academicYear',
            'semester',
        ]);

        $history = ClassEnrollment::query()
            ->with(['schoolClass', 'academicYear', 'semester'])
            ->where('student_id', $classEnrollment->student_id)
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('class_enrollments.show', compact('classEnrollment', 'history'));
    }

    /** Show the edit form for the specified enrollment. */
    public function edit(ClassEnrollment $classEnrollment): View
    {
        abort_unless(Gate::allows('update.class-enrollments'), 403);

        $classEnrollment->load(['student', 'schoolClass']);

        return view('class_enrollments.edit', $this->formData(
            $classEnrollment,
            (string) old('student_id', $classEnrollment->student_id),
            (string) old('academic_year_id', $classEnrollment->academic_year_id)
        ) + ['enrollment' => $classEnrollment]);
    }

    /** Update the specified enrollment. */
    public function update(Request $request, ClassEnrollment $classEnrollment): RedirectResponse
    {
        abort_unless(Gate::allows('update.class-enrollments'), 403);

        $classEnrollment->update($this->validateEnrollment($request, $classEnrollment));

        return redirect()->route('class-enrollments.index')
            ->with('success', 'Enrollment siswa berhasil diperbarui.');
    }

    /** Remove the specified enrollment. */
    public function destroy(ClassEnrollment $classEnrollment): RedirectResponse
    {
        abort_unless(Gate::allows('delete.class-enrollments'), 403);

        $classEnrollment->delete();

        return redirect()->route('class-enrollments.index')
            ->with('success', 'Enrollment siswa berhasil dihapus.');
    }

    /** Show the transfer form for an active enrollment. */
    public function transferForm(ClassEnrollment $classEnrollment): View|RedirectResponse
    {
        abort_unless(Gate::allows('update.class-enrollments'), 403);

        $classEnrollment->load(['student', 'schoolClass', 'academicYear', 'semester']);

        if ($classEnrollment->status !== 'active') {
            return redirect()->route('class-enrollments.show', $classEnrollment)
                ->withErrors(['status' => 'Hanya enrollment aktif yang dapat ditransfer.']);
        }

        $classes = SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->where('status', true)
            ->whereKeyNot($classEnrollment->class_id)
            ->orderBy('name')
            ->get();

        $semesters = Semester::query()
            ->where('academic_year_id', $classEnrollment->academic_year_id)
            ->orderBy('start_date')
            ->get();

        return view('class_enrollments.transfer', compact('classEnrollment', 'classes', 'semesters'));
    }

    /** Transfer an active enrollment to a new class without overwriting its history. */
    public function transfer(Request $request, ClassEnrollment $classEnrollment): RedirectResponse
    {
        abort_unless(Gate::allows('update.class-enrollments'), 403);

        $classEnrollment->loadMissing('student');

        if ($classEnrollment->status !== 'active') {
            return redirect()->route('class-enrollments.show', $classEnrollment)
                ->withErrors(['status' => 'Hanya enrollment aktif yang dapat ditransfer.']);
        }

        $validated = $this->validateTransfer($request, $classEnrollment);

        $newEnrollment = DB::transaction(function () use ($classEnrollment, $validated): ClassEnrollment {
            $oldEndDate = Carbon::parse($validated['start_date'])->subDay()->toDateString();

            $classEnrollment->update([
                'end_date' => $oldEndDate,
                'status' => 'transferred',
            ]);

            return ClassEnrollment::create([
                'student_id' => $classEnrollment->student_id,
                'class_id' => $validated['class_id'],
                'academic_year_id' => $classEnrollment->academic_year_id,
                'semester_id' => $validated['semester_id'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'status' => 'active',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('class-enrollments.show', $newEnrollment)
            ->with('success', 'Enrollment berhasil ditransfer. Riwayat enrollment lama tetap tersimpan.');
    }

    /**
     * Validate an enrollment payload, foreign key consistency and overlaps.
     *
     * @return array<string, mixed>
     */
    private function validateEnrollment(Request $request, ?ClassEnrollment $enrollment = null): array
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', Rule::in(ClassEnrollment::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['semester_id'] = $validated['semester_id'] ?? null;
        $validated['notes'] = $validated['notes'] ?? null;

        $this->ensureSemesterMatchesAcademicYear($validated);
        $this->ensureReferencesAreActive($validated, $enrollment);

        if ($validated['status'] === 'active') {
            $this->ensureNoOverlappingEnrollment($validated, $enrollment);
        }

        return $validated;
    }

    /**
     * Validate a transfer payload against the source enrollment.
     *
     * @return array<string, mixed>
     */
    private function validateTransfer(Request $request, ClassEnrollment $source): array
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
            'start_date' => ['required', 'date', 'after:'.$source->start_date->toDateString()],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['semester_id'] = $validated['semester_id'] ?? null;
        $validated['notes'] = $validated['notes'] ?? null;

        if ((int) $validated['class_id'] === (int) $source->class_id) {
            throw ValidationException::withMessages([
                'class_id' => 'Kelas tujuan harus berbeda dari kelas asal.',
            ]);
        }

        $targetClass = SchoolClass::query()->find($validated['class_id']);

        if (! $targetClass || ! $targetClass->status) {
            throw ValidationException::withMessages([
                'class_id' => 'Kelas yang dipilih tidak aktif.',
            ]);
        }

        if ($validated['semester_id'] !== null) {
            $semester = Semester::query()->find($validated['semester_id']);

            if (! $semester || (int) $semester->academic_year_id !== (int) $source->academic_year_id) {
                throw ValidationException::withMessages([
                    'semester_id' => 'Semester yang dipilih tidak sesuai dengan tahun ajaran enrollment.',
                ]);
            }
        }

        $this->ensureNoOverlappingEnrollment([
            'student_id' => $source->student_id,
            'academic_year_id' => $source->academic_year_id,
            'semester_id' => $validated['semester_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
        ], $source);

        return $validated;
    }

    /**
     * Ensure the selected semester belongs to the selected academic year.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureSemesterMatchesAcademicYear(array $data): void
    {
        if ($data['semester_id'] === null) {
            return;
        }

        $semester = Semester::query()->find($data['semester_id']);

        if (! $semester || (int) $semester->academic_year_id !== (int) $data['academic_year_id']) {
            throw ValidationException::withMessages([
                'semester_id' => 'Semester yang dipilih tidak sesuai dengan tahun ajaran yang dipilih.',
            ]);
        }
    }

    /**
     * Ensure newly selected or active student/class references are active.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureReferencesAreActive(array $data, ?ClassEnrollment $enrollment = null): void
    {
        $student = Student::query()->find($data['student_id']);
        $studentChanged = $enrollment === null || (int) $data['student_id'] !== (int) $enrollment->student_id;
        $activated = $enrollment !== null && $data['status'] === 'active' && $enrollment->status !== 'active';

        if (! $student || (($studentChanged || $activated || $enrollment === null) && $student->status !== 'active')) {
            throw ValidationException::withMessages([
                'student_id' => 'Siswa yang dipilih tidak aktif dan tidak dapat di-enroll.',
            ]);
        }

        $schoolClass = SchoolClass::query()->find($data['class_id']);
        $classChanged = $enrollment === null || (int) $data['class_id'] !== (int) $enrollment->class_id;

        if (! $schoolClass || (($classChanged || $activated || $enrollment === null) && ! $schoolClass->status)) {
            throw ValidationException::withMessages([
                'class_id' => 'Kelas yang dipilih tidak aktif dan tidak dapat menerima enrollment baru.',
            ]);
        }
    }

    /**
     * Prevent overlapping active enrollments for a student in the same academic year.
     *
     * @param  array<string, mixed>  $data
     */
    private function ensureNoOverlappingEnrollment(array $data, ?ClassEnrollment $ignore = null): void
    {
        $startDate = Carbon::parse($data['start_date'])->toDateString();
        $endDate = isset($data['end_date']) && $data['end_date'] !== null
            ? Carbon::parse($data['end_date'])->toDateString()
            : null;

        $query = ClassEnrollment::query()
            ->where('student_id', $data['student_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->where('status', 'active')
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->whereDate('start_date', '<=', $endDate ?? '9999-12-31')
            ->where(function ($query) use ($startDate): void {
                $query->whereNull('end_date')->orWhereDate('end_date', '>=', $startDate);
            });

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'student_id' => 'Siswa sudah memiliki enrollment aktif yang beririsan pada periode yang sama.',
            ]);
        }
    }

    /**
     * Build shared form data, including existing active enrollments for warning display.
     *
     * @return array<string, mixed>
     */
    private function formData(
        ?ClassEnrollment $enrollment = null,
        string $selectedStudentId = '',
        string $selectedAcademicYearId = ''
    ): array {
        $students = Student::query()
            ->where(function ($query) use ($enrollment): void {
                $query->where('status', 'active');

                if ($enrollment !== null) {
                    $query->orWhereKey($enrollment->student_id);
                }
            })
            ->orderBy('full_name')
            ->get();

        $classes = SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->where(function ($query) use ($enrollment): void {
                $query->where('status', true);

                if ($enrollment !== null) {
                    $query->orWhereKey($enrollment->class_id);
                }
            })
            ->orderBy('name')
            ->get();

        $existingEnrollments = collect();

        if ($selectedStudentId !== '') {
            $existingEnrollments = ClassEnrollment::query()
                ->with(['schoolClass', 'academicYear', 'semester'])
                ->where('student_id', $selectedStudentId)
                ->where('status', 'active')
                ->when($selectedAcademicYearId !== '', fn ($query) => $query->where('academic_year_id', $selectedAcademicYearId))
                ->when($enrollment !== null, fn ($query) => $query->whereKeyNot($enrollment->getKey()))
                ->orderBy('start_date')
                ->get();
        }

        return [
            'students' => $students,
            'classes' => $classes,
            'academicYears' => $this->academicYears(),
            'semesters' => $this->semesters(),
            'existingEnrollments' => $existingEnrollments,
            'selectedStudentId' => $selectedStudentId,
            'selectedAcademicYearId' => $selectedAcademicYearId,
        ];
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
    private function classesForFilter(): Collection
    {
        return SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->orderBy('name')
            ->get();
    }
}
