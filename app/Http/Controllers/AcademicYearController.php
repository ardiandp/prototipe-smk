<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AcademicYearController extends Controller
{
    /** Display a listing of academic years. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.academic-years'), 403);

        $academicYears = AcademicYear::withCount('semesters')
            ->orderByDesc('start_date')
            ->get();

        return view('academic_years.index', compact('academicYears'));
    }

    /** Show the form for creating a new academic year. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.academic-years'), 403);

        return view('academic_years.create');
    }

    /** Store a newly created academic year. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.academic-years'), 403);

        $validated = $this->validatePeriod($request);

        DB::transaction(function () use ($validated): void {
            if ($validated['status'] === 'active') {
                AcademicYear::where('status', 'active')->update(['status' => 'draft']);
            }

            AcademicYear::create($validated);
        });

        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /** Show the form for editing the specified academic year. */
    public function edit(AcademicYear $academicYear): View
    {
        abort_unless(Gate::allows('update.academic-years'), 403);

        return view('academic_years.edit', compact('academicYear'));
    }

    /** Update the specified academic year. */
    public function update(Request $request, AcademicYear $academicYear): RedirectResponse
    {
        abort_unless(Gate::allows('update.academic-years'), 403);

        // Editing a closed period requires an explicit permission.
        if ($academicYear->status === 'closed') {
            abort_unless(Gate::allows('manage-closed-periods'), 403);
        }

        $validated = $this->validatePeriod($request, $academicYear);

        DB::transaction(function () use ($academicYear, $validated): void {
            if ($validated['status'] === 'active') {
                AcademicYear::where('status', 'active')
                    ->whereKeyNot($academicYear->getKey())
                    ->update(['status' => 'draft']);
            }

            $academicYear->update($validated);
        });

        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /** Remove the specified academic year. */
    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        abort_unless(Gate::allows('delete.academic-years'), 403);

        if ($academicYear->status === 'closed') {
            return back()->withErrors(['status' => 'Tahun ajaran yang sudah ditutup tidak dapat dihapus.']);
        }

        if ($academicYear->semesters()->exists()) {
            return back()->withErrors(['status' => 'Tahun ajaran masih memiliki semester dan tidak dapat dihapus.']);
        }

        if ($academicYear->enrollments()->exists()) {
            return back()->withErrors(['status' => 'Tahun ajaran masih direferensikan oleh enrollment siswa dan tidak dapat dihapus.']);
        }

        if ($academicYear->homeroomAssignments()->exists()) {
            return back()->withErrors(['status' => 'Tahun ajaran masih direferensikan oleh penugasan wali kelas dan tidak dapat dihapus.']);
        }

        if ($academicYear->teacherAssignments()->exists()) {
            return back()->withErrors(['status' => 'Tahun ajaran masih direferensikan oleh penugasan guru dan tidak dapat dihapus.']);
        }

        $academicYear->delete();

        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Validate an academic year period and prevent overlapping ranges.
     *
     * @return array<string, mixed>
     */
    private function validatePeriod(Request $request, ?AcademicYear $academicYear = null): array
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:academic_years,name'.($academicYear ? ','.$academicYear->getKey() : ''),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'string', 'in:draft,active,closed'],
        ]);

        $overlaps = AcademicYear::query()
            ->when($academicYear, fn ($query) => $query->whereKeyNot($academicYear->getKey()))
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages([
                'start_date' => 'Rentang tanggal bertumpang tindih dengan tahun ajaran lain.',
            ]);
        }

        return $validated;
    }
}
