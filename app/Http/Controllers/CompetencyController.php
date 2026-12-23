<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompetencyController extends Controller
{
    /** Display a searchable, filterable list of competencies. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.competencies'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $departmentId = $request->query('department_id');

        $competencies = Competency::query()
            ->with('department')
            ->withCount('classes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('status', $status === '1'))
            ->when($departmentId !== null && $departmentId !== '', fn ($query) => $query->where('department_id', $departmentId))
            ->orderBy('code')
            ->get();

        $departments = Department::orderBy('code')->get();

        return view('competencies.index', compact('competencies', 'departments', 'search', 'status', 'departmentId'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.competencies'), 403);

        $departments = Department::orderBy('code')->get();

        return view('competencies.create', compact('departments'));
    }

    /** Store a new competency. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.competencies'), 403);

        Competency::create($this->validateCompetency($request));

        return redirect()->route('competencies.index')
            ->with('success', 'Kompetensi keahlian berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(Competency $competency): View
    {
        abort_unless(Gate::allows('update.competencies'), 403);

        $departments = Department::orderBy('code')->get();

        return view('competencies.edit', compact('competency', 'departments'));
    }

    /** Update a competency. */
    public function update(Request $request, Competency $competency): RedirectResponse
    {
        abort_unless(Gate::allows('update.competencies'), 403);

        $competency->update($this->validateCompetency($request, $competency));

        return redirect()->route('competencies.index')
            ->with('success', 'Kompetensi keahlian berhasil diperbarui.');
    }

    /** Delete a competency only when no class references it. */
    public function destroy(Competency $competency): RedirectResponse
    {
        abort_unless(Gate::allows('delete.competencies'), 403);

        if ($competency->classes()->exists()) {
            return back()->withErrors([
                'competency' => 'Kompetensi keahlian masih direferensikan oleh kelas dan tidak dapat dihapus. Nonaktifkan kompetensi ini sebagai gantinya.',
            ]);
        }

        $competency->delete();

        return redirect()->route('competencies.index')
            ->with('success', 'Kompetensi keahlian berhasil dihapus.');
    }

    /** Deactivate a competency without deleting the record. */
    public function deactivate(Competency $competency): RedirectResponse
    {
        abort_unless(Gate::allows('update.competencies'), 403);

        $competency->update(['status' => false]);

        return redirect()->route('competencies.index')
            ->with('success', 'Kompetensi keahlian berhasil dinonaktifkan.');
    }

    /**
     * Validate a competency payload, including its department reference.
     *
     * @return array<string, mixed>
     */
    private function validateCompetency(Request $request, ?Competency $competency = null): array
    {
        return $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('competencies', 'code')->ignore($competency?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
