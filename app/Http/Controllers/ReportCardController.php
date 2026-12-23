<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.report_cards'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $studentId = $request->query('student_id');

        $reportCards = ReportCard::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('student', fn ($q) => $q->where('full_name', 'like', "%{$search}%"))
                        ->orWhereHas('student', fn ($q) => $q->where('nis', 'like', "%{$search}%"));
                });
            })
            ->when($studentId !== '', fn ($query) => $query->where('student_id', $studentId))
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->with(['student', 'grades.student', 'grades.assessmentComponent'])
            ->active()
            ->orderBy('published_at', 'desc')
            ->get();

        $students = Student::active()->get();

        return view('report_cards.index', compact('reportCards', 'search', 'status', 'students'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.report_cards'), 403);

        $students = Student::active()->whereHas('class', fn ($q) => $q->where('status', true))->get();

        return view('report_cards.create', compact('students'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.report_cards'), 403);

        $validated = $this->validateReportCard($request);

        $reportCard = ReportCard::create($validated);

        return redirect()->route('report_cards.show', $reportCard)
            ->with('success', 'NilaiRaport berhasil dibuat.');
    }

    /** Show the specified resource. */
    public function show(ReportCard $reportCard): View
    {
        abort_unless(Gate::allows('view.report_cards'), 403);

        $reportCard->load(['student', 'grades', 'grades.assessmentComponent', 'class', 'academicYear', 'semester']);

        return view('report_cards.show', compact('reportCard'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(ReportCard $reportCard): View
    {
        abort_unless(Gate::allows('update.report_cards'), 403);

        return view('report_cards.edit', compact('reportCard'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, ReportCard $reportCard): RedirectResponse
    {
        abort_unless(Gate::allows('update.report_cards'), 403);

        $validated = $this->validateReportCard($request, $reportCard);

        $reportCard->update($validated);

        return redirect()->route('report_cards.show', $reportCard)
            ->with('success', 'NilaiRaport berhasil diperbarui.');
    }

    /** Publish a report card. */
    public function publish(ReportCard $reportCard): RedirectResponse
    {
        abort_unless(Gate::allows('publish.report_cards'), 403);

        $reportCard->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()->route('report_cards.show', $reportCard)
            ->with('success', 'NilaiRaport berhasil diterbitkan.');
    }

    /**
     * Validate a report card payload.
     *
     * @return array<string, mixed>
     */
    private function validateReportCard(Request $request, ?ReportCard $reportCard = null): array
    {
        return $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'status' => ['required', 'string', 'in:draft,published'],
        ]);
    }
}
