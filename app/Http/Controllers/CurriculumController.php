<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Competency;
use App\Models\Curriculum;
use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $curricula = Curriculum::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('academicYear', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['draft', 'active', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->with('academicYear')
            ->orderBy('name')
            ->get();

        return view('curricula.index', compact('curricula', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        $academicYears = AcademicYear::active()->get();
        $subjects = Subject::active()->orderBy('name')->get();
        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('curricula.create', compact('academicYears', 'subjects', 'competencies', 'educationLevels'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        $validated = $this->validateCurriculum($request);

        $curriculum = Curriculum::create($validated);

        return redirect()->route('curricula.index')
            ->with('success', 'Curriculum berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(Curriculum $curriculum): View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $curriculum->load(['academicYear', 'curriculumSubjects', 'curriculumSubjects.subject', 'curriculumSubjects.competency']);

        return view('curricula.show', compact('curriculum'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Curriculum $curriculum): View
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $academicYears = AcademicYear::active()->get();
        $subjects = Subject::active()->orderBy('name')->get();
        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('curricula.edit', compact('curriculum', 'academicYears', 'subjects', 'competencies', 'educationLevels'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Curriculum $curriculum): RedirectResponse
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $validated = $this->validateCurriculum($request, $curriculum);

        $curriculum->update($validated);

        return redirect()->route('curricula.index')
            ->with('success', 'Curriculum berhasil diperbarui.');
    }

    /**
     * Validate a curriculum payload.
     *
     * @return array<string, mixed>
     */
    private function validateCurriculum(Request $request, ?Curriculum $curriculum = null): array
    {
        return $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,active,archived'],
        ]);
    }
}
