<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TaskAssignment;
use App\Models\WorkOrder;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskAssignmentController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.task_assignments'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $workOrderId = $request->query('work_order_id');
        $studentId = $request->query('student_id');

        $taskAssignments = TaskAssignment::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('task_name', 'like', "%{$search}%")
                        ->orWhereHas('student', fn ($q) => $q->where('full_name', 'like', "%{$search%")));
                });
            })
            ->when($workOrderId !== '', fn ($query) => $query->where('work_order_id', $workOrderId))
            ->when($studentId !== '', fn ($query) => $query->where('student_id', $studentId))
            ->when(in_array($status, ['pending', 'in_progress', 'completed', 'failed'], true), fn ($query) => $query->where('status', $status))
            ->with(['student', 'workOrder'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $workOrders = WorkOrder::active()->get();

        return view('task_assignments.index', compact('taskAssignments', 'search', 'status', 'workOrders'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.task_assignments'), 403);

        $workOrders = WorkOrder::where('status', 'approved')->get();

        return view('task_assignments.create', compact('workOrders'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.task_assignments'), 403);

        $validated = $this->validateTaskAssignment($request);

        $taskAssignment = TaskAssignment::create($validated);

        return redirect()->route('task_assignments.show', $taskAssignment)
            ->with('success', 'Tugas berhasil diassigned.');
    }

    /** Show the specified resource. */
    public function show(TaskAssignment $taskAssignment): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.task_assignments'), 403);

        $taskAssignment->load(['student', 'workOrder', 'material', 'teacher']);

        return view('task_assignments.show', compact('taskAssignment'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(TaskAssignment $taskAssignment): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.task_assignments'), 403);

        $workOrders = WorkOrder::where('status', 'approved')->get();

        return view('task_assignments.edit', compact('taskAssignment', 'workOrders'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, TaskAssignment $taskAssignment): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.task_assignments'), 403);

        $validated = $this->validateTaskAssignment($request, $taskAssignment);

        $taskAssignment->update($validated);

        return redirect()->route('task_assignments.show', $taskAssignment)
            ->with('success', 'Tugas berhasil diupdate.');
    }

    /**\n     * Validate a task assignment payload.\n     */\n    private function validateTaskAssignment(Request $request, ?TaskAssignment $taskAssignment = null): array\n    {\n        return $request->validate([\n            'work_order_id' => ['required', 'exists:work_orders,id'],\n            'student_id' => ['required', 'exists:students,id'],\n            'teacher_id' => ['nullable', 'exists:teachers,id'],\n            'material_id' => ['nullable', 'exists:materials,id'],\n            'task_name' => ['required', 'string', 'max:255'],\n            'instructions' => ['nullable', 'string'],\n            'status' => ['required', 'string', 'in:pending,in_progress,completed,failed'],\n        ]);\n    }\n}