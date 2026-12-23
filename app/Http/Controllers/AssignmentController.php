<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Class as ClassModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.assignments'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $classId = $request->query('class_id');

        $assignments = Assignment::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($classId !== '', fn ($query) => $query->where('class_id', $classId))
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->with(['class', 'submissions'])
            ->active()
            ->orderBy('open_at', 'desc')
            ->get();

        $classes = ClassModel::active()->get();

        return view('assignments.index', compact('assignments', 'search', 'status', 'classes'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.assignments'), 403);

        $classes = ClassModel::active()->get();

        return view('assignments.create', compact('classes'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.assignments'), 403);

        $validated = $this->validateAssignment($request);

        $assignment = Assignment::create($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil dibuat.');
    }

    /** Show the specified resource. */
    public function show(Assignment $assignment): View
    {
        abort_unless(Gate::allows('view.assignments'), 403);

        $assignment->load(['class', 'submissions', 'submissions.student']);

        return view('assignments.show', compact('assignment'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Assignment $assignment): View
    {
        abort_unless(Gate::allows('update.assignments'), 403);

        $classes = ClassModel::active()->get();

        return view('assignments.edit', compact('assignment', 'classes'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        abort_unless(Gate::allows('update.assignments'), 403);

        $validated = $this->validateAssignment($request, $assignment);

        $assignment->update($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil diperbarui.');
    }

    /**
     * Validate an assignment payload.
     *
     * @return array<string, mixed>
     */
    private function validateAssignment(Request $request, ?Assignment $assignment = null): array
    {
        return $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'open_at' => ['required', 'date', 'after_or_equal:today'],
            'deadline' => ['required', 'date', 'after_or_equal:open_at'],
            'max_score' => ['required', 'integer', 'min:1'],
            'submission_type' => ['required', 'string', 'in:online,offline,hybrid'],
            'status' => ['required', 'string', 'in:draft,published'],
        ]);
    }
}
