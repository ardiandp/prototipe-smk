<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Competency;
use App\Models\Curriculum;
use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    /** Display a searchable, filterable list of curricula. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $curricula = Curriculum::query()
            ->with('academicYear')
            ->withCount('curriculumSubjects')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('academicYear', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['draft', 'active', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->get();

        return view('curricula.index', compact('curricula', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        $academicYears = $this->academicYears();

        return view('curricula.create', compact('academicYears'));
    }

    /** Store a new curriculum. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.curricula'), 403);

        Curriculum::create($this->validateCurriculum($request));

        return redirect()->route('curricula.index')
            ->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    /** Show the specified curriculum and its subject mappings. */
    public function show(Curriculum $curriculum): View
    {
        abort_unless(Gate::allows('view.curricula'), 403);

        $curriculum->load([
            'academicYear',
            'curriculumSubjects.subject',
            'curriculumSubjects.competency',
            'curriculumSubjects.educationLevel',
        ]);

        $mappings = $curriculum->curriculumSubjects
            ->sortBy(fn ($mapping) => sprintf(
                '%02d-%s-%s',
                $mapping->educationLevel?->sort_order ?? 99,
                $mapping->educationLevel?->code ?? '',
                $mapping->subject?->code ?? ''
            ))
            ->values();

        $subjects = Subject::active()->orderBy('code')->get();
        $competencies = Competency::active()->orderBy('code')->get();
        $educationLevels = EducationLevel::ordered()->get();

        return view('curricula.show', compact(
            'curriculum',
            'mappings',
            'subjects',
            'competencies',
            'educationLevels'
        ));
    }

    /** Show the edit form for the specified curriculum. */
    public function edit(Curriculum $curriculum): View
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $academicYears = $this->academicYears();

        return view('curricula.edit', compact('curriculum', 'academicYears'));
    }

    /** Update the specified curriculum. */
    public function update(Request $request, Curriculum $curriculum): RedirectResponse
    {
        abort_unless(Gate::allows('update.curricula'), 403);

        $curriculum->update($this->validateCurriculum($request));

        return redirect()->route('curricula.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    /** Remove the specified curriculum and its mappings. */
    public function destroy(Curriculum $curriculum): RedirectResponse
    {
        abort_unless(Gate::allows('delete.curricula'), 403);

        $curriculum->delete();

        return redirect()->route('curricula.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }

    /**
     * Validate a curriculum payload.
     *
     * @return array<string, mixed>
     */
    private function validateCurriculum(Request $request): array
    {
        return $request->validate([
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,active,archived'],
        ]);
    }

    /** @return Collection<int, AcademicYear> */
    private function academicYears()
    {
        return AcademicYear::query()->orderByDesc('start_date')->get();
    }
}
