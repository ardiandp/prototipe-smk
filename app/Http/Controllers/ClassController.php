<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Class as ClassModel;
use App\Models\Competency;
use App\Models\EducationLevel;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClassController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.classes'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $classes = Class::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('competency', fn ($q) => $q->where('name', 'like', "%{$search%")));
                });
            })
            ->when(in_array($status, [true, false], true), fn ($query) => $query->where('status', $status))
            ->with(['competency', 'educationLevel'])
            ->active()
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('classes.index', compact('classes', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.classes'), 403);

        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('classes.create', compact('competencies', 'educationLevels'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.classes'), 403);

        $validated = $this->validateClass($request);

        ClassModel::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(Class $class): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.classes'), 403);

        $class->load(['competency', 'educationLevel', 'students']);

        return view('classes.show', compact('class'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Class $class): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.classes'), 403);

        $competencies = Competency::active()->orderBy('name')->get();
        $educationLevels = EducationLevel::active()->orderBy('name')->get();

        return view('classes.edit', compact('class', 'competencies', 'educationLevels'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Class $class): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.classes'), 403);

        $validated = $this->validateClass($request, $class);

        $class->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /**\n     * Validate a class payload.\n     */\n    private function validateClass(Request $request, ?ClassModel $class = null): array\n    {\n        return $request->validate([\n            'competency_id' => ['required', 'exists:competencies,id'],\n            'education_level_id' => ['required', 'exists:education_levels,id'],\n            'name' => ['required', 'string', 'max:255'],\n            'capacity' => ['required', 'integer', 'min:1'],\n            'status' => ['required', 'boolean'],\n        ]);\n    }\n}