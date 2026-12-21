<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AssessmentComponent;
use App\Models\Assignment;
use App\Models\AssessmentGrade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssessmentComponentController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.assessment_components'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $assignmentId = $request->query('assignment_id');

        $components = AssessmentComponent::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($assignmentId !== '', fn ($query) => $query->where('assignment_id', $assignmentId))
            ->when(in_array($status, ['active', 'pending', 'submitted', 'approved'], true), fn ($query) => $query->where('status', $status))
            ->with(['assignment', 'grades.student'])
            ->active()
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $assignments = Assignment::active()->get();

        return view('assessment_components.index', compact('components', 'search', 'status', 'assignments'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.assessment_components'), 403);

        $assignments = Assignment::active()->get();

        return view('assessment_components.create', compact('assignments'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.assessment_components'), 403);

        $validated = $this->validateAssessmentComponent($request);

        $component = AssessmentComponent::create($validated);

        return redirect()->route('assessment_components.index')
            ->with('success', 'Komponen assessmen berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(AssessmentComponent $component): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.assessment_components'), 403);

        $component->load(['assignment', 'grades.student']);

        return view('assessment_components.show', compact('component'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(AssessmentComponent $component): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.assessment_components'), 403);

        $assignments = Assignment::active()->get();

        return view('assessment_components.edit', compact('component', 'assignments'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, AssessmentComponent $component): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.assessment_components'), 403);

        $validated = $this->validateAssessmentComponent($request, $component);

        $component->update($validated);

        return redirect()->route('assessment_components.index')
            ->with('success', 'Komponen assessmen berhasil diperbarui.');
    }

    /**\n     * Validate an assessment component payload.\n     */\n    private function validateAssessmentComponent(Request $request, ?AssessmentComponent $component = null): array\n    {\n        return $request->validate([\n            'assignment_id' => ['required', 'exists:assignments,id'],\n            'name' => ['required', 'string', 'max:255'],\n            'description' => ['nullable', 'string'],\n            'weight' => ['required', 'numeric', 'min:0', 'max:100'],\n            'score_range_min' => ['nullable', 'integer', 'min:0'],\n            'score_range_max' => ['nullable', 'integer', 'min:1'],\n            'status' => ['required', 'string', 'in:active,pending,submitted,approved'],\n        ]);\n    }\n}