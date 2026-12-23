<?php

namespace App\Http\Controllers;

use App\Models\AssessmentComponent;
use App\Models\Assignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssessmentComponentController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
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
            ->get();

        $assignments = Assignment::active()->get();

        return view('assessment_components.index', compact('components', 'search', 'status', 'assignments'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.assessment_components'), 403);

        $assignments = Assignment::active()->get();

        return view('assessment_components.create', compact('assignments'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.assessment_components'), 403);

        $validated = $this->validateAssessmentComponent($request);

        $component = AssessmentComponent::create($validated);

        return redirect()->route('assessment_components.index')
            ->with('success', 'Komponen assessmen berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(AssessmentComponent $component): View
    {
        abort_unless(Gate::allows('view.assessment_components'), 403);

        $component->load(['assignment', 'grades.student']);

        return view('assessment_components.show', compact('component'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(AssessmentComponent $component): View
    {
        abort_unless(Gate::allows('update.assessment_components'), 403);

        $assignments = Assignment::active()->get();

        return view('assessment_components.edit', compact('component', 'assignments'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, AssessmentComponent $component): RedirectResponse
    {
        abort_unless(Gate::allows('update.assessment_components'), 403);

        $validated = $this->validateAssessmentComponent($request, $component);

        $component->update($validated);

        return redirect()->route('assessment_components.index')
            ->with('success', 'Komponen assessmen berhasil diperbarui.');
    }

    /**
     * Validate an assessment component payload.
     *
     * @return array<string, mixed>
     */
    private function validateAssessmentComponent(Request $request, ?AssessmentComponent $component = null): array
    {
        return $request->validate([
            'assignment_id' => ['required', 'exists:assignments,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'score_range_min' => ['nullable', 'integer', 'min:0'],
            'score_range_max' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:active,pending,submitted,approved'],
        ]);
    }
}
