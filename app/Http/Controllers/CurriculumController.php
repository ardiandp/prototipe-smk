<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\Competency;
use App\Models\EducationLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CurriculumController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $curricula = Curriculum::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('academicYear', fn ($q) => $q->where('name', 'like', "%{$search%")));
                });
            })
            ->when(in_array($status, ['draft', 'active', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->with('academicYear')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('curricula.index', compact('curricula', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        $academicYears = AcademicYear::active()->get();
        $subjects = Subject::active()->orderBy('name')->get();
        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('curricula.create', compact('academicYears', 'subjects', 'competencies', 'educationLevels'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        $validated = $this->validateCurriculum($request);

        $curriculum = Curriculum::create($validated);

        return redirect()->route('curricula.index')
            ->with('success', 'Curriculum berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(Curriculum $curriculum): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $curriculum->load(['academicYear', 'curriculumSubjects', 'curriculumSubjects.subject', 'curriculumSubjects.competency']);

        return view('curricula.show', compact('curriculum'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Curriculum $curriculum): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $academicYears = AcademicYear::active()->get();
        $subjects = Subject::active()->orderBy('name')->get();
        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('curricula.edit', compact('curriculum', 'academicYears', 'subjects', 'competencies', 'educationLevels'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Curriculum $curriculum): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $validated = $this->validateCurriculum($request, $curriculum);

        $curriculum->update($validated);

        return redirect()->route('curricula.index')
            ->with('success', 'Curriculum berhasil diperbarui.');
    }

    /**\n     * Validate a curriculum payload.\n     */\n    private function validateCurriculum(Request $request, ?Curriculum $curriculum = null): array\n    {\n        return $request->validate([\n            'academic_year_id' => ['required', 'exists:academic_years,id'],\n            'name' => ['required', 'string', 'max:255'],\n            'status' => ['required', 'string', 'in:draft,active,archived'],\n        ]);\n    }\n}