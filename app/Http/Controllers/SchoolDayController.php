<?php

namespace App\Http\Controllers;

use App\Models\SchoolDay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolDayController extends Controller
{
    /** Display a searchable, filterable list of school days. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.school-days'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $schoolDays = SchoolDay::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('day_of_week', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', $status === '1'))
            ->orderBy('sort_order')
            ->orderBy('day_of_week')
            ->get();

        return view('school_days.index', compact('schoolDays', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.school-days'), 403);

        return view('school_days.create');
    }

    /** Store a new school day. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.school-days'), 403);

        SchoolDay::query()->create($this->validateSchoolDay($request));

        return redirect()->route('school-days.index')
            ->with('success', 'Hari sekolah berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(SchoolDay $schoolDay): View
    {
        abort_unless(Gate::allows('update.school-days'), 403);

        return view('school_days.edit', compact('schoolDay'));
    }

    /** Update the specified school day. */
    public function update(Request $request, SchoolDay $schoolDay): RedirectResponse
    {
        abort_unless(Gate::allows('update.school-days'), 403);

        $schoolDay->update($this->validateSchoolDay($request, $schoolDay));

        return redirect()->route('school-days.index')
            ->with('success', 'Hari sekolah berhasil diperbarui.');
    }

    /** Remove the specified school day. */
    public function destroy(SchoolDay $schoolDay): RedirectResponse
    {
        abort_unless(Gate::allows('delete.school-days'), 403);

        $schoolDay->delete();

        return redirect()->route('school-days.index')
            ->with('success', 'Hari sekolah berhasil dihapus.');
    }

    /**
     * Validate a school day payload.
     *
     * @return array<string, mixed>
     */
    private function validateSchoolDay(Request $request, ?SchoolDay $schoolDay = null): array
    {
        $validated = $request->validate([
            'day_of_week' => [
                'required',
                'integer',
                'between:1,7',
                Rule::unique('school_days', 'day_of_week')->ignore($schoolDay?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = array_key_exists('is_active', $validated)
            ? (bool) $validated['is_active']
            : ($schoolDay?->is_active ?? true);

        return $validated;
    }
}
