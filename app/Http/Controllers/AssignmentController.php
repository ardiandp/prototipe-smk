<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Class as ClassModel;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssignmentController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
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
            ->paginate(15)
            ->withQueryString();

        $classes = Class::active()->get();

        return view('assignments.index', compact('assignments', 'search', 'status', 'classes'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.assignments'), 403);

        $classes = Class::active()->get();

        return view('assignments.create', compact('classes'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.assignments'), 403);

        $validated = $this->validateAssignment($request);

        $assignment = Assignment::create($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil dibuat.');
    }

    /** Show the specified resource. */
    public function show(Assignment $assignment): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.assignments'), 403);

        $assignment->load(['class', 'submissions', 'submissions.student']);

        return view('assignments.show', compact('assignment'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Assignment $assignment): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.assignments'), 403);

        $classes = Class::active()->get();

        return view('assignments.edit', compact('assignment', 'classes'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Assignment $assignment): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.assignments'), 403);

        $validated = $this->validateAssignment($request, $assignment);

        $assignment->update($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil diperbarui.');
    }

    /**\n     * Validate an assignment payload.\n     */\n    private function validateAssignment(Request $request, ?Assignment $assignment = null): array\n    {\n        return $request->validate([\n            'class_id' => ['required', 'exists:classes,id'],\n            'title' => ['required', 'string', 'max:255'],\n            'description' => ['nullable', 'string'],\n            'open_at' => ['required', 'date', 'today_or_after'],\n            'deadline' => ['required', 'date', 'after_or_equal:open_at'],\n            'max_score' => ['required', 'integer', 'min:1'],\n            'submission_type' => ['required', 'string', 'in:online,offline,hybrid'],\n            'status' => ['required', 'string', 'in:draft,published'],\n        ]);\n    }\n}