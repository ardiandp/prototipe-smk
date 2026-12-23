<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationLevelController extends Controller
{
    /** Display the education levels ordered by sequence. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.education-levels'), 403);

        $search = trim((string) $request->query('q'));

        $educationLevels = EducationLevel::query()
            ->withCount('classes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->ordered()
            ->get();

        return view('education_levels.index', compact('educationLevels', 'search'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.education-levels'), 403);

        return view('education_levels.create');
    }

    /** Store a new education level. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.education-levels'), 403);

        EducationLevel::create($this->validateEducationLevel($request));

        return redirect()->route('education-levels.index')
            ->with('success', 'Tingkat pendidikan berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(EducationLevel $educationLevel): View
    {
        abort_unless(Gate::allows('update.education-levels'), 403);

        return view('education_levels.edit', compact('educationLevel'));
    }

    /** Update an education level. */
    public function update(Request $request, EducationLevel $educationLevel): RedirectResponse
    {
        abort_unless(Gate::allows('update.education-levels'), 403);

        $educationLevel->update($this->validateEducationLevel($request, $educationLevel));

        return redirect()->route('education-levels.index')
            ->with('success', 'Tingkat pendidikan berhasil diperbarui.');
    }

    /** Delete an education level only when no class references it. */
    public function destroy(EducationLevel $educationLevel): RedirectResponse
    {
        abort_unless(Gate::allows('delete.education-levels'), 403);

        if ($educationLevel->classes()->exists() || $educationLevel->curriculumSubjects()->exists()) {
            return back()->withErrors([
                'education_level' => 'Tingkat pendidikan masih direferensikan oleh kelas atau mapping kurikulum dan tidak dapat dihapus.',
            ]);
        }

        $educationLevel->delete();

        return redirect()->route('education-levels.index')
            ->with('success', 'Tingkat pendidikan berhasil dihapus.');
    }

    /**
     * Validate an education level payload.
     *
     * @return array<string, mixed>
     */
    private function validateEducationLevel(Request $request, ?EducationLevel $educationLevel = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('education_levels', 'code')->ignore($educationLevel?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
    }
}
