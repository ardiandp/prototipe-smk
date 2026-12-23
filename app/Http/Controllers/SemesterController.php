<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SemesterController extends Controller
{
    /** Display a listing of semesters. */
    public function index(): View
    {
        abort_unless(Gate::allows('view.semesters'), 403);

        $semesters = Semester::with('academicYear')
            ->orderByDesc('start_date')
            ->get();

        return view('semesters.index', compact('semesters'));
    }

    /** Show the form for creating a new semester. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.semesters'), 403);

        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('semesters.create', compact('academicYears'));
    }

    /** Store a newly created semester. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.semesters'), 403);

        $validated = $this->validateSemester($request);
        $academicYear = $this->resolveAcademicYear($validated['academic_year_id']);

        $this->guardClosedAcademicYear($academicYear);
        $this->guardActiveSemester($validated, $academicYear);

        DB::transaction(function () use ($validated): void {
            if ($validated['status'] === 'active') {
                Semester::where('academic_year_id', $validated['academic_year_id'])
                    ->where('status', 'active')
                    ->update(['status' => 'draft']);
            }

            Semester::create($validated);
        });

        return redirect()->route('semesters.index')
            ->with('success', 'Semester berhasil ditambahkan.');
    }

    /** Show the form for editing the specified semester. */
    public function edit(Semester $semester): View
    {
        abort_unless(Gate::allows('update.semesters'), 403);

        $this->guardClosedSemester($semester);

        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('semesters.edit', compact('semester', 'academicYears'));
    }

    /** Update the specified semester. */
    public function update(Request $request, Semester $semester): RedirectResponse
    {
        abort_unless(Gate::allows('update.semesters'), 403);

        $this->guardClosedSemester($semester);

        $validated = $this->validateSemester($request, $semester);
        $academicYear = $this->resolveAcademicYear($validated['academic_year_id']);

        $this->guardClosedAcademicYear($academicYear);
        $this->guardActiveSemester($validated, $academicYear);

        DB::transaction(function () use ($semester, $validated): void {
            if ($validated['status'] === 'active') {
                Semester::where('academic_year_id', $validated['academic_year_id'])
                    ->where('status', 'active')
                    ->whereKeyNot($semester->getKey())
                    ->update(['status' => 'draft']);
            }

            $semester->update($validated);
        });

        return redirect()->route('semesters.index')
            ->with('success', 'Semester berhasil diperbarui.');
    }

    /** Remove the specified semester. */
    public function destroy(Semester $semester): RedirectResponse
    {
        abort_unless(Gate::allows('delete.semesters'), 403);

        $this->guardClosedSemester($semester);

        if ($semester->enrollments()->exists()) {
            return back()->withErrors([
                'semester' => 'Semester masih direferensikan oleh enrollment siswa dan tidak dapat dihapus.',
            ]);
        }

        if ($semester->teacherAssignments()->exists()) {
            return back()->withErrors([
                'semester' => 'Semester masih direferensikan oleh penugasan guru dan tidak dapat dihapus.',
            ]);
        }

        $semester->delete();

        return redirect()->route('semesters.index')
            ->with('success', 'Semester berhasil dihapus.');
    }

    /**
     * Validate a semester payload and ensure it belongs to its academic year.
     *
     * @return array<string, mixed>
     */
    private function validateSemester(Request $request, ?Semester $semester = null): array
    {
        $academicYearId = (int) $request->input('academic_year_id');

        $validated = $request->validate([
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('semesters', 'name')
                    ->where(fn ($query) => $query->where('academic_year_id', $academicYearId))
                    ->ignore($semester?->getKey()),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'string', 'in:draft,active,closed'],
        ]);

        $academicYear = $this->resolveAcademicYear($validated['academic_year_id']);

        if (
            $validated['start_date'] < $academicYear->start_date->toDateString()
            || $validated['end_date'] > $academicYear->end_date->toDateString()
        ) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal semester harus berada dalam rentang tahun ajaran.',
            ]);
        }

        return $validated;
    }

    private function resolveAcademicYear(int $id): AcademicYear
    {
        return AcademicYear::findOrFail($id);
    }

    /** Prevent changes to a closed semester without the explicit permission. */
    private function guardClosedSemester(Semester $semester): void
    {
        if ($semester->status === 'closed') {
            abort_unless(Gate::allows('manage-closed-periods'), 403);
        }
    }

    /** Prevent changes inside a closed academic year without the explicit permission. */
    private function guardClosedAcademicYear(AcademicYear $academicYear): void
    {
        if ($academicYear->status === 'closed' && ! Gate::allows('manage-closed-periods')) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Tahun ajaran sudah ditutup dan tidak dapat diubah.',
            ]);
        }
    }

    /**
     * An active semester can only exist inside an active academic year.
     *
     * @param  array<string, mixed>  $validated
     */
    private function guardActiveSemester(array $validated, AcademicYear $academicYear): void
    {
        if ($validated['status'] === 'active' && $academicYear->status !== 'active') {
            throw ValidationException::withMessages([
                'status' => 'Semester aktif harus berada pada tahun ajaran aktif.',
            ]);
        }
    }
}
