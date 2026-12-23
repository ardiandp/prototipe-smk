<?php

namespace App\Http\Controllers;

use App\Models\TeachingJournal;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeachingJournalController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.teaching_journals'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $workOrderId = $request->query('work_order_id');
        $studentId = $request->query('student_id');

        $teachingJournals = TeachingJournal::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('instructions', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($q) => $q->where('full_name', 'like', "%{$search}%"));
                });
            })
            ->when($workOrderId !== '', fn ($query) => $query->where('work_order_id', $workOrderId))
            ->when($studentId !== '', fn ($query) => $query->where('student_id', $studentId))
            ->when(in_array($status, ['pending', 'in_progress', 'completed', 'failed'], true), fn ($query) => $query->where('status', $status))
            ->with(['workOrder', 'student', 'teacher', 'scheduleOccurrence'])
            ->orderBy('created_at', 'desc')
            ->get();

        $workOrders = WorkOrder::where('status', 'approved')->get();

        return view('teaching_journals.index', compact('teachingJournals', 'search', 'status', 'workOrders'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.teaching_journals'), 403);

        $workOrders = WorkOrder::where('status', 'approved')->get();

        return view('teaching_journals.create', compact('workOrders'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.teaching_journals'), 403);

        $validated = $this->validateTeachingJournal($request);

        $teachingJournal = TeachingJournal::create($validated);

        return redirect()->route('teaching_journals.show', $teachingJournal)
            ->with('success', 'Jurnal pengajaran berhasil dicatat.');
    }

    /** Show the specified resource. */
    public function show(TeachingJournal $teachingJournal): View
    {
        abort_unless(Gate::allows('view.teaching_journals'), 403);

        $teachingJournal->load(['workOrder', 'student', 'teacher', 'scheduleOccurrence']);

        return view('teaching_journals.show', compact('teachingJournal'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(TeachingJournal $teachingJournal): View
    {
        abort_unless(Gate::allows('update.teaching_journals'), 403);

        $workOrders = WorkOrder::where('status', 'approved')->get();

        return view('teaching_journals.edit', compact('teachingJournal', 'workOrders'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, TeachingJournal $teachingJournal): RedirectResponse
    {
        abort_unless(Gate::allows('update.teaching_journals'), 403);

        $validated = $this->validateTeachingJournal($request, $teachingJournal);

        $teachingJournal->update($validated);

        return redirect()->route('teaching_journals.show', $teachingJournal)
            ->with('success', 'Jurnal pengajaran berhasil diupdate.');
    }

    /**
     * Validate a teaching journal payload.
     *
     * @return array<string, mixed>
     */
    private function validateTeachingJournal(Request $request, ?TeachingJournal $teachingJournal = null): array
    {
        return $request->validate([
            'work_order_id' => ['required', 'exists:work_orders,id'],
            'student_id' => ['required', 'exists:students,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'schedule_occurrence_id' => ['nullable', 'exists:schedule_occurrences,id'],
            'instructions' => ['required', 'string'],
            'output_quantity' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed,failed'],
        ]);
    }
}
