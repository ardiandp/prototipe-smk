<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    /** Display a searchable, filterable list of teachers. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.teachers'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $teachers = Teacher::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('employee_number', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, Teacher::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderBy('full_name')
            ->get();

        return view('teachers.index', compact('teachers', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.teachers'), 403);

        return view('teachers.create');
    }

    /** Store a new teacher. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.teachers'), 403);

        Teacher::create($this->validateTeacher($request));

        return redirect()->route('teachers.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    /** Show a teacher and their assignment summary. */
    public function show(Teacher $teacher): View
    {
        abort_unless(Gate::allows('view.teachers'), 403);

        $teacher->load([
            'user',
            'teacherAssignments' => fn ($query) => $query
                ->with(['subject', 'schoolClass', 'academicYear', 'semester'])
                ->orderByDesc('academic_year_id')
                ->orderBy('class_id')
                ->orderBy('subject_id'),
        ]);

        $activeAssignments = $teacher->teacherAssignments->where('status', 'active');

        return view('teachers.show', [
            'teacher' => $teacher,
            'activeAssignmentCount' => $activeAssignments->count(),
            'activeAllocatedHours' => $activeAssignments->sum('allocated_hours'),
        ]);
    }

    /** Show the edit form. */
    public function edit(Teacher $teacher): View
    {
        abort_unless(Gate::allows('update.teachers'), 403);

        return view('teachers.edit', compact('teacher'));
    }

    /** Update a teacher. */
    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        abort_unless(Gate::allows('update.teachers'), 403);

        $teacher->update($this->validateTeacher($request, $teacher));

        return redirect()->route('teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /** Deactivate a teacher without deleting the record. */
    public function deactivate(Teacher $teacher): RedirectResponse
    {
        abort_unless(Gate::allows('update.teachers'), 403);

        $teacher->update(['status' => 'inactive']);

        return redirect()->route('teachers.index')
            ->with('success', 'Guru berhasil dinonaktifkan.');
    }

    /**
     * Validate a teacher payload; the employee number is optional but unique when filled.
     *
     * @return array<string, mixed>
     */
    private function validateTeacher(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'employee_number' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('teachers', 'employee_number')->ignore($teacher?->getKey()),
            ],
            'nuptk' => ['nullable', 'string', 'max:30'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('teachers', 'email')->ignore($teacher?->getKey()),
            ],
            'status' => ['required', 'string', 'in:'.implode(',', Teacher::STATUSES)],
        ]);
    }
}
