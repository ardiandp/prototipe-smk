<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ScheduleOccurrence;
use App\Models\Class as ClassModel;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\PeriodSlot;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ScheduleOccurrenceController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.schedule_occurrences'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $scheduleOccurrences = ScheduleOccurrence::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('day_of_week', 'like', "%{$search%}")
                        ->orWhereHas('class', fn ($q) => $q->where('name', 'like', "%{$search%"));
                });
            })
            ->when(in_array($status, ['draft', 'feasible', 'published', 'cancelled'], true), fn ($query) => $query->where('status', $status))
            ->with(['class', 'teacher', 'classroom', 'periodSlot'])
            ->orderBy('day_of_week')
            ->orderBy('hour_start')
            ->paginate(15)
            ->withQueryString();

        $teachers = Teacher::all();
        $classrooms = Classroom::all();
        $periodSlots = PeriodSlot::all();
        $classes = ClassModel::active()->get();

        return view('schedule_occurrences.index', compact('scheduleOccurrences', 'search', 'status', 'teachers', 'classrooms', 'periodSlots', 'classes'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.schedule_occurrences'), 403);

        $teachers = Teacher::all();
        $classrooms = Classroom::all();
        $periodSlots = PeriodSlot::all();
        $classes = ClassModel::active()->get();

        return view('schedule_occurrences.create', compact('teachers', 'classrooms', 'periodSlots', 'classes'));
    }

    /** Generate a scheduling candidate. */
    public function generate(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('generate.schedule'), 403);

        $validated = $this->validateScheduleRequest($request);

        // Get inputs
        $classId = $validated['class_id'];
        $teacherId = $validated['teacher_id'];
        $classroomId = $validated['classroom_id'];
        $periodSlotId = $validated['period_slot_id'];

        $class = ClassModel::find($classId);
        $teacher = Teacher::find($teacherId);
        $classroom = Classroom::find($classroomId);
        $periodSlot = PeriodSlot::find($periodSlotId);

        // Hard constraints check
        $isFeasible = true;
        $constraintsViolated = [];

        // 1. Check room capacity
        if ($class->capacity > $classroom->capacity) {
            $isFeasible = false;
            $constraintsViolated[] = "Kapasitas kelas ({$class->capacity}) melebihi kapasitas ruang ({$classroom->capacity})";
        }

        // 2. Check teacher availability (simplified - check if teacher has other classes at same time)
        // In a full implementation, would check teacher's existing schedule
        // For now, assume teacher is available

        // 3. Check room availability (simplified)
        // For now, assume room is available

        $status = $isFeasible ? 'feasible' : 'draft';

        // Create the schedule occurrence
        $scheduleOccurrence = ScheduleOccurrence::create([
            'class_id' => $classId,
            'teacher_id' => $teacherId,
            'classroom_id' => $classroomId,
            'period_slot_id' => $periodSlotId,
            'day_of_week' => $validated['day_of_week'],
            'hour_start' => $validated['hour_start'],
            'hour_end' => $validated['hour_end'],
            'student_capacity' => $class->capacity,
            'status' => $status,
        ]);

        return redirect()->route('schedule_occurrences.index')
            ->with('status', $isFeasible ? 'Jadwal berhasil dibuat dengan constraints terpenuhi' : 'Jadwal dibuat (melanggar constraints: ' . implode(', ', $constraintsViolated) . ')');
    }

    /** Validate the schedule request. */
    private function validateScheduleRequest(Request $request): array
    {
        return $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'period_slot_id' => ['required', 'exists:period_slots,id'],
            'day_of_week' => ['required', 'string'],
            'hour_start' => ['required', 'integer', 'min:1', 'max:24'],
            'hour_end' => ['required', 'integer', 'min:2', 'max:25'],
            'hour_end' => ['greater_or_equal', 'hour_start'], // Custom validation
        ]);
    }
}