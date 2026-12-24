<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /** Display a searchable, filterable list of subjects. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.subjects'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $subjectGroup = trim((string) $request->query('subject_group'));

        $subjects = Subject::query()
            ->withCount('curriculumSubjects')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('subject_group', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('status', $status === '1'))
            ->when($subjectGroup !== '', fn ($query) => $query->where('subject_group', $subjectGroup))
            ->orderBy('code')
            ->get();

        $groups = $this->availableGroups();

        return view('subjects.index', compact('subjects', 'groups', 'search', 'status', 'subjectGroup'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.subjects'), 403);

        $groups = $this->availableGroups();

        return view('subjects.create', compact('groups'));
    }

    /** Store a new subject. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.subjects'), 403);

        Subject::create($this->validateSubject($request));

        return redirect()->route('subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(Subject $subject): View
    {
        abort_unless(Gate::allows('update.subjects'), 403);

        $groups = $this->availableGroups();

        return view('subjects.edit', compact('subject', 'groups'));
    }

    /** Update a subject. */
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        abort_unless(Gate::allows('update.subjects'), 403);

        $subject->update($this->validateSubject($request, $subject));

        return redirect()->route('subjects.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /** Delete a subject only when no curriculum mapping references it. */
    public function destroy(Subject $subject): RedirectResponse
    {
        abort_unless(Gate::allows('delete.subjects'), 403);

        if ($subject->curriculumSubjects()->exists()) {
            return back()->withErrors([
                'subject' => 'Mata pelajaran masih direferensikan oleh kurikulum dan tidak dapat dihapus. Nonaktifkan mata pelajaran ini sebagai gantinya.',
            ]);
        }

        if ($subject->schedules()->exists()) {
            return back()->withErrors([
                'subject' => 'Mata pelajaran masih direferensikan oleh jadwal mingguan dan tidak dapat dihapus. Nonaktifkan mata pelajaran ini sebagai gantinya.',
            ]);
        }

        if ($subject->teacherAssignments()->exists()) {
            return back()->withErrors([
                'subject' => 'Mata pelajaran masih direferensikan oleh penugasan guru dan tidak dapat dihapus. Nonaktifkan mata pelajaran ini sebagai gantinya.',
            ]);
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    /** Deactivate a subject without deleting the record. */
    public function deactivate(Subject $subject): RedirectResponse
    {
        abort_unless(Gate::allows('update.subjects'), 403);

        $subject->update(['status' => false]);

        return redirect()->route('subjects.index')
            ->with('success', 'Mata pelajaran berhasil dinonaktifkan.');
    }

    /**
     * Validate a subject payload, enforcing unique subject codes.
     *
     * @return array<string, mixed>
     */
    private function validateSubject(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('subjects', 'code')->ignore($subject?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'subject_group' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'boolean'],
        ]);
    }

    /**
     * Build the list of subject groups available for filtering and suggestions.
     *
     * @return array<int, string>
     */
    private function availableGroups(): array
    {
        return Subject::query()
            ->whereNotNull('subject_group')
            ->where('subject_group', '!=', '')
            ->distinct()
            ->orderBy('subject_group')
            ->pluck('subject_group')
            ->all();
    }
}
