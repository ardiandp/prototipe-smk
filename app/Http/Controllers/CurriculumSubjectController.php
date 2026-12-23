<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CurriculumSubjectController extends Controller
{
    /** Display a searchable, filterable list of curriculum subject mappings. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.curriculum-subjects'), 403);

        $search = trim((string) $request->query('q'));
        $curriculumId = $request->query('curriculum_id');
        $educationLevelId = $request->query('education_level_id');

        $mappings = CurriculumSubject::query()
            ->with(['curriculum.academicYear', 'subject', 'competency', 'educationLevel'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('subject', function ($subjectQuery) use ($search) {
                        $subjectQuery->where('code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    })->orWhereHas('curriculum', fn ($curriculumQuery) => $curriculumQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($curriculumId !== null && $curriculumId !== '', fn ($query) => $query->where('curriculum_id', $curriculumId))
            ->when($educationLevelId !== null && $educationLevelId !== '', fn ($query) => $query->where('education_level_id', $educationLevelId))
            ->orderBy('curriculum_id')
            ->orderBy('education_level_id')
            ->orderBy('subject_id')
            ->get();

        $curricula = $this->curricula();
        $educationLevels = EducationLevel::ordered()->get();

        return view('curriculum_subjects.index', compact(
            'mappings',
            'curricula',
            'educationLevels',
            'search',
            'curriculumId',
            'educationLevelId'
        ));
    }

    /** Show the create form. */
    public function create(Request $request): View
    {
        abort_unless(Gate::allows('create.curriculum-subjects'), 403);

        $selectedCurriculumId = $request->query('curriculum_id');
        $curricula = $this->curricula();
        $subjects = Subject::active()->orderBy('code')->get();
        $competencies = Competency::active()->orderBy('code')->get();
        $educationLevels = EducationLevel::ordered()->get();

        return view('curriculum_subjects.create', compact(
            'curricula',
            'subjects',
            'competencies',
            'educationLevels',
            'selectedCurriculumId'
        ));
    }

    /** Store a new subject mapping. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.curriculum-subjects'), 403);

        $validated = $this->validateMapping($request);
        CurriculumSubject::create($validated);

        return redirect()->route('curricula.show', $validated['curriculum_id'])
            ->with('success', 'Mapping mata pelajaran berhasil ditambahkan.');
    }

    /** Show the edit form for a mapping. */
    public function edit(CurriculumSubject $curriculumSubject): View
    {
        abort_unless(Gate::allows('update.curriculum-subjects'), 403);

        $curricula = $this->curricula();
        $subjects = Subject::active()->orderBy('code')->get();
        $competencies = Competency::active()->orderBy('code')->get();
        $educationLevels = EducationLevel::ordered()->get();

        return view('curriculum_subjects.edit', compact(
            'curriculumSubject',
            'curricula',
            'subjects',
            'competencies',
            'educationLevels'
        ));
    }

    /** Update a subject mapping. */
    public function update(Request $request, CurriculumSubject $curriculumSubject): RedirectResponse
    {
        abort_unless(Gate::allows('update.curriculum-subjects'), 403);

        $validated = $this->validateMapping($request, $curriculumSubject);
        $curriculumSubject->update($validated);

        return redirect()->route('curricula.show', $validated['curriculum_id'])
            ->with('success', 'Mapping mata pelajaran berhasil diperbarui.');
    }

    /** Remove a subject mapping. */
    public function destroy(CurriculumSubject $curriculumSubject): RedirectResponse
    {
        abort_unless(Gate::allows('delete.curriculum-subjects'), 403);

        $curriculumId = $curriculumSubject->curriculum_id;
        $curriculumSubject->delete();

        return redirect()->route('curricula.show', $curriculumId)
            ->with('success', 'Mapping mata pelajaran berhasil dihapus.');
    }

    /**
     * Validate a curriculum subject mapping, including weekly hours and duplicates.
     *
     * @return array<string, mixed>
     */
    private function validateMapping(Request $request, ?CurriculumSubject $curriculumSubject = null): array
    {
        $validated = $request->validate([
            'curriculum_id' => ['required', 'integer', 'exists:curricula,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'competency_id' => ['nullable', 'integer', 'exists:competencies,id'],
            'education_level_id' => ['required', 'integer', 'exists:education_levels,id'],
            'weekly_hours' => ['required', 'integer', 'min:1', 'max:40'],
        ]);

        $validated['competency_id'] = $validated['competency_id'] ?? null;

        $duplicate = CurriculumSubject::query()
            ->where('curriculum_id', $validated['curriculum_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('education_level_id', $validated['education_level_id'])
            ->when(
                $validated['competency_id'] === null,
                fn ($query) => $query->whereNull('competency_id'),
                fn ($query) => $query->where('competency_id', $validated['competency_id'])
            )
            ->when($curriculumSubject, fn ($query) => $query->whereKeyNot($curriculumSubject->getKey()))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'subject_id' => 'Mapping mata pelajaran dengan tingkat dan kompetensi tersebut sudah ada pada kurikulum ini.',
            ]);
        }

        return $validated;
    }

    /** @return Collection<int, Curriculum> */
    private function curricula()
    {
        return Curriculum::query()
            ->with('academicYear')
            ->orderBy('name')
            ->get();
    }
}
