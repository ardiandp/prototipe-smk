<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /** Display a searchable, filterable list of departments. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.departments'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $departments = Department::query()
            ->withCount('competencies')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('status', $status === '1'))
            ->orderBy('code')
            ->get();

        return view('departments.index', compact('departments', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.departments'), 403);

        return view('departments.create');
    }

    /** Store a new department. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.departments'), 403);

        Department::create($this->validateDepartment($request));

        return redirect()->route('departments.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(Department $department): View
    {
        abort_unless(Gate::allows('update.departments'), 403);

        return view('departments.edit', compact('department'));
    }

    /** Update a department. */
    public function update(Request $request, Department $department): RedirectResponse
    {
        abort_unless(Gate::allows('update.departments'), 403);

        $department->update($this->validateDepartment($request, $department));

        return redirect()->route('departments.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    /** Delete a department only when no competency references it. */
    public function destroy(Department $department): RedirectResponse
    {
        abort_unless(Gate::allows('delete.departments'), 403);

        if ($department->competencies()->exists()) {
            return back()->withErrors([
                'department' => 'Jurusan masih direferensikan oleh kompetensi keahlian dan tidak dapat dihapus. Nonaktifkan jurusan ini sebagai gantinya.',
            ]);
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }

    /** Deactivate a department without deleting the record. */
    public function deactivate(Department $department): RedirectResponse
    {
        abort_unless(Gate::allows('update.departments'), 403);

        $department->update(['status' => false]);

        return redirect()->route('departments.index')
            ->with('success', 'Jurusan berhasil dinonaktifkan.');
    }

    /**
     * Validate a department payload.
     *
     * @return array<string, mixed>
     */
    private function validateDepartment(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('departments', 'code')->ignore($department?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
