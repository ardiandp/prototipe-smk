<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    /** Display a searchable, filterable list of students. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.students'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $students = Student::query()
            ->with('guardians')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, Student::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderBy('full_name')
            ->get();

        return view('students.index', compact('students', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.students'), 403);

        $guardians = Guardian::active()->orderBy('full_name')->get();

        return view('students.create', compact('guardians'));
    }

    /** Store a new student. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.students'), 403);

        $validated = $this->validateStudent($request);
        $guardians = $this->extractGuardians($validated);

        DB::transaction(function () use ($validated, $guardians): void {
            $student = Student::create($validated);

            $student->guardians()->sync($guardians);
        });

        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    /** Show the student detail with guardians and enrollment history. */
    public function show(Student $student): View
    {
        abort_unless(Gate::allows('view.students'), 403);

        $student->load([
            'guardians',
            'user',
            'enrollments' => fn ($query) => $query
                ->with(['schoolClass', 'academicYear', 'semester'])
                ->orderByDesc('start_date')
                ->orderByDesc('id'),
        ]);

        return view('students.show', compact('student'));
    }

    /** Show the edit form. */
    public function edit(Student $student): View
    {
        abort_unless(Gate::allows('update.students'), 403);

        $student->load('guardians');
        $guardians = Guardian::active()->orderBy('full_name')->get();

        return view('students.edit', compact('student', 'guardians'));
    }

    /** Update a student. */
    public function update(Request $request, Student $student): RedirectResponse
    {
        abort_unless(Gate::allows('update.students'), 403);

        $validated = $this->validateStudent($request, $student);
        $guardians = $this->extractGuardians($validated);

        DB::transaction(function () use ($student, $validated, $guardians): void {
            $student->update($validated);

            $student->guardians()->sync($guardians);
        });

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /** Deactivate a student instead of deleting the record. */
    public function deactivate(Student $student): RedirectResponse
    {
        abort_unless(Gate::allows('update.students'), 403);

        $student->update(['status' => 'inactive']);

        return redirect()->route('students.index')
            ->with('success', 'Siswa berhasil dinonaktifkan.');
    }

    /**
     * Validate a student payload, including uniqueness of NIS and optional NISN.
     *
     * @return array<string, mixed>
     */
    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'nis')->ignore($student?->getKey()),
            ],
            'nisn' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('students', 'nisn')->ignore($student?->getKey()),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'in:L,P'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'admission_year' => ['nullable', 'integer', 'between:1990,'.(now()->year + 1)],
            'status' => ['required', 'string', 'in:'.implode(',', Student::STATUSES)],
            'guardians' => ['nullable', 'array'],
            'guardians.*.id' => ['required', 'integer', 'exists:guardians,id'],
            'guardians.*.relationship' => ['required', 'string', 'max:50'],
            'guardians.*.is_primary' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Convert the guardian payload into a sync array keyed by guardian id.
     *
     * @param  array<string, mixed>  $validated
     * @return array<int, array<string, mixed>>
     */
    private function extractGuardians(array $validated): array
    {
        $guardians = [];

        foreach ($validated['guardians'] ?? [] as $relation) {
            $guardians[(int) $relation['id']] = [
                'relationship' => $relation['relationship'],
                'is_primary' => (bool) ($relation['is_primary'] ?? false),
            ];
        }

        return $guardians;
    }
}
