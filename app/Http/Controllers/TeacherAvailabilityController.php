<?php

namespace App\Http\Controllers;

use App\Models\PeriodSlot;
use App\Models\SchoolDay;
use App\Models\Teacher;
use App\Models\TeacherAvailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherAvailabilityController extends Controller
{
    /** Display a searchable, filterable list of teacher availability records. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.teacher-availabilities'), 403);

        $search = trim((string) $request->query('q'));
        $teacherId = $request->query('teacher_id');
        $dayOfWeek = $request->query('day_of_week');
        $periodSlotId = $request->query('period_slot_id');
        $availability = $request->query('availability');

        $teacherAvailabilities = TeacherAvailability::query()
            ->with(['teacher', 'periodSlot'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('reason', 'like', "%{$search}%")
                        ->orWhereHas('teacher', function ($query) use ($search): void {
                            $query->where('full_name', 'like', "%{$search}%")
                                ->orWhere('employee_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when(filled($teacherId), fn ($query) => $query->where('teacher_id', $teacherId))
            ->when(in_array((string) $dayOfWeek, ['1', '2', '3', '4', '5', '6', '7'], true), fn ($query) => $query->where('day_of_week', $dayOfWeek))
            ->when(filled($periodSlotId), fn ($query) => $query->where('period_slot_id', $periodSlotId))
            ->when(in_array($availability, ['0', '1'], true), fn ($query) => $query->where('is_available', $availability === '1'))
            ->orderBy('day_of_week')
            ->orderBy('period_slot_id')
            ->orderBy('teacher_id')
            ->get();

        return view('teacher_availabilities.index', $this->formOptions() + [
            'teacherAvailabilities' => $teacherAvailabilities,
            'search' => $search,
            'teacherId' => $teacherId,
            'dayOfWeek' => $dayOfWeek,
            'periodSlotId' => $periodSlotId,
            'availability' => $availability,
        ]);
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.teacher-availabilities'), 403);

        return view('teacher_availabilities.create', $this->formOptions());
    }

    /** Store a new teacher availability record. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.teacher-availabilities'), 403);

        TeacherAvailability::query()->create($this->validateAvailability($request));

        return redirect()->route('teacher-availabilities.index')
            ->with('success', 'Ketersediaan guru berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(TeacherAvailability $teacherAvailability): View
    {
        abort_unless(Gate::allows('update.teacher-availabilities'), 403);

        $teacherAvailability->load(['teacher', 'periodSlot']);

        return view('teacher_availabilities.edit', $this->formOptions() + [
            'teacherAvailability' => $teacherAvailability,
        ]);
    }

    /** Update the specified teacher availability record. */
    public function update(Request $request, TeacherAvailability $teacherAvailability): RedirectResponse
    {
        abort_unless(Gate::allows('update.teacher-availabilities'), 403);

        $teacherAvailability->update($this->validateAvailability($request, $teacherAvailability));

        return redirect()->route('teacher-availabilities.index')
            ->with('success', 'Ketersediaan guru berhasil diperbarui.');
    }

    /** Remove the specified teacher availability record. */
    public function destroy(TeacherAvailability $teacherAvailability): RedirectResponse
    {
        abort_unless(Gate::allows('delete.teacher-availabilities'), 403);

        $teacherAvailability->delete();

        return redirect()->route('teacher-availabilities.index')
            ->with('success', 'Ketersediaan guru berhasil dihapus.');
    }

    /**
     * Build shared options for the list filters and create/edit forms.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'teachers' => Teacher::query()->orderBy('full_name')->get(),
            'days' => SchoolDay::DAY_NAMES,
            'periodSlots' => PeriodSlot::query()->orderBy('period_number')->get(),
        ];
    }

    /**
     * Validate an availability payload and enforce one record per teacher, day and slot.
     *
     * @return array<string, mixed>
     */
    private function validateAvailability(Request $request, ?TeacherAvailability $availability = null): array
    {
        $validated = $request->validate([
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('teachers', 'id')->whereNull('deleted_at'),
            ],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'period_slot_id' => ['required', 'integer', 'exists:period_slots,id'],
            'is_available' => ['sometimes', 'boolean'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $duplicate = TeacherAvailability::query()
            ->where('teacher_id', $validated['teacher_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('period_slot_id', $validated['period_slot_id'])
            ->when($availability !== null, fn ($query) => $query->whereKeyNot($availability->getKey()))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'period_slot_id' => 'Ketersediaan guru untuk hari dan slot jam pelajaran ini sudah dikonfigurasi.',
            ]);
        }

        $validated['is_available'] = array_key_exists('is_available', $validated)
            ? (bool) $validated['is_available']
            : ($availability?->is_available ?? true);

        $reason = trim((string) ($validated['reason'] ?? ''));
        $validated['reason'] = $reason === '' ? null : $reason;

        return $validated;
    }
}
