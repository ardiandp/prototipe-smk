<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\EducationLevel;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    /** Display a searchable, filterable list of classes. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.classes'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $classes = SchoolClass::query()
            ->with(['competency', 'educationLevel'])
            ->withCount('scheduleOccurrences')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('competency', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('status', $status === '1'))
            ->orderBy('name')
            ->get();

        return view('classes.index', compact('classes', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.classes'), 403);

        $competencies = Competency::orderBy('code')->get();
        $educationLevels = EducationLevel::ordered()->get();

        return view('classes.create', compact('competencies', 'educationLevels'));
    }

    /** Store a new class. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.classes'), 403);

        SchoolClass::create($this->validateClass($request));

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /** Show the specified class. */
    public function show(SchoolClass $schoolClass): View
    {
        abort_unless(Gate::allows('view.classes'), 403);

        $schoolClass->load(['competency', 'educationLevel']);

        return view('classes.show', compact('schoolClass'));
    }

    /** Show the edit form. */
    public function edit(SchoolClass $schoolClass): View
    {
        abort_unless(Gate::allows('update.classes'), 403);

        $competencies = Competency::orderBy('code')->get();
        $educationLevels = EducationLevel::ordered()->get();

        return view('classes.edit', compact('schoolClass', 'competencies', 'educationLevels'));
    }

    /** Update the specified class. */
    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        abort_unless(Gate::allows('update.classes'), 403);

        $schoolClass->update($this->validateClass($request, $schoolClass));

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /** Delete a class only when no schedule references it. */
    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        abort_unless(Gate::allows('delete.classes'), 403);

        if ($schoolClass->schedules()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas masih direferensikan oleh jadwal mingguan dan tidak dapat dihapus. Nonaktifkan kelas ini sebagai gantinya.',
            ]);
        }

        if ($schoolClass->scheduleOccurrences()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas masih direferensikan oleh jadwal dan tidak dapat dihapus. Nonaktifkan kelas ini sebagai gantinya.',
            ]);
        }

        if ($schoolClass->enrollments()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas masih direferensikan oleh enrollment siswa dan tidak dapat dihapus. Nonaktifkan kelas ini sebagai gantinya.',
            ]);
        }

        if ($schoolClass->homeroomAssignments()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas masih direferensikan oleh penugasan wali kelas dan tidak dapat dihapus. Nonaktifkan kelas ini sebagai gantinya.',
            ]);
        }

        if ($schoolClass->teacherAssignments()->exists()) {
            return back()->withErrors([
                'class' => 'Kelas masih direferensikan oleh penugasan guru dan tidak dapat dihapus. Nonaktifkan kelas ini sebagai gantinya.',
            ]);
        }

        $schoolClass->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    /** Deactivate a class without deleting the record. */
    public function deactivate(SchoolClass $schoolClass): RedirectResponse
    {
        abort_unless(Gate::allows('update.classes'), 403);

        $schoolClass->update(['status' => false]);

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil dinonaktifkan.');
    }

    /**
     * Validate a class payload, including its competency and level references.
     *
     * @return array<string, mixed>
     */
    private function validateClass(Request $request, ?SchoolClass $schoolClass = null): array
    {
        return $request->validate([
            'competency_id' => ['required', 'integer', 'exists:competencies,id'],
            'education_level_id' => ['required', 'integer', 'exists:education_levels,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classes', 'name')
                    ->where(fn ($query) => $query
                        ->where('competency_id', $request->input('competency_id'))
                        ->where('education_level_id', $request->input('education_level_id')))
                    ->ignore($schoolClass?->getKey()),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
