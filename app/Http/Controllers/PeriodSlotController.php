<?php

namespace App\Http\Controllers;

use App\Models\PeriodSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeriodSlotController extends Controller
{
    /** Display a searchable, filterable list of period slots. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.period-slots'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $slotType = $request->query('slot_type');

        $periodSlots = PeriodSlot::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('period_number', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', $status === '1'))
            ->when(in_array($slotType, PeriodSlot::SLOT_TYPES, true), fn ($query) => $query->where('slot_type', $slotType))
            ->orderBy('period_number')
            ->get();

        return view('period_slots.index', compact('periodSlots', 'search', 'status', 'slotType'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.period-slots'), 403);

        return view('period_slots.create');
    }

    /** Store a new period slot. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.period-slots'), 403);

        PeriodSlot::query()->create($this->validatePeriodSlot($request));

        return redirect()->route('period-slots.index')
            ->with('success', 'Slot jam pelajaran berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(PeriodSlot $periodSlot): View
    {
        abort_unless(Gate::allows('update.period-slots'), 403);

        return view('period_slots.edit', compact('periodSlot'));
    }

    /** Update the specified period slot. */
    public function update(Request $request, PeriodSlot $periodSlot): RedirectResponse
    {
        abort_unless(Gate::allows('update.period-slots'), 403);

        $periodSlot->update($this->validatePeriodSlot($request, $periodSlot));

        return redirect()->route('period-slots.index')
            ->with('success', 'Slot jam pelajaran berhasil diperbarui.');
    }

    /** Remove the specified period slot only when no schedule references it. */
    public function destroy(PeriodSlot $periodSlot): RedirectResponse
    {
        abort_unless(Gate::allows('delete.period-slots'), 403);

        if ($periodSlot->startSchedules()->exists() || $periodSlot->endSchedules()->exists()) {
            return back()->withErrors([
                'period_slot' => 'Slot jam pelajaran masih direferensikan oleh jadwal mingguan dan tidak dapat dihapus. Nonaktifkan slot ini sebagai gantinya.',
            ]);
        }

        if ($periodSlot->scheduleOccurrences()->exists()) {
            return back()->withErrors([
                'period_slot' => 'Slot jam pelajaran masih direferensikan oleh jadwal dan tidak dapat dihapus. Nonaktifkan slot ini sebagai gantinya.',
            ]);
        }

        if ($periodSlot->teacherAvailabilities()->exists()) {
            return back()->withErrors([
                'period_slot' => 'Slot jam pelajaran masih digunakan oleh konfigurasi ketersediaan guru dan tidak dapat dihapus. Nonaktifkan slot ini sebagai gantinya.',
            ]);
        }

        $periodSlot->delete();

        return redirect()->route('period-slots.index')
            ->with('success', 'Slot jam pelajaran berhasil dihapus.');
    }

    /**
     * Validate a period slot payload, time range and overlap against existing slots.
     *
     * @return array<string, mixed>
     */
    private function validatePeriodSlot(Request $request, ?PeriodSlot $periodSlot = null): array
    {
        $validated = $request->validate([
            'period_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('period_slots', 'period_number')->ignore($periodSlot?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'slot_type' => ['required', 'string', Rule::in(PeriodSlot::SLOT_TYPES)],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $startMinutes = $this->timeToMinutes($validated['start_time']);
        $endMinutes = $this->timeToMinutes($validated['end_time']);

        if ($endMinutes <= $startMinutes) {
            throw ValidationException::withMessages([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        $overlaps = PeriodSlot::query()
            ->when($periodSlot !== null, fn ($query) => $query->whereKeyNot($periodSlot->getKey()))
            ->get(['start_time', 'end_time'])
            ->contains(function (PeriodSlot $existing) use ($startMinutes, $endMinutes): bool {
                $existingStart = $this->timeToMinutes((string) $existing->start_time);
                $existingEnd = $this->timeToMinutes((string) $existing->end_time);

                return $startMinutes < $existingEnd && $endMinutes > $existingStart;
            });

        if ($overlaps) {
            throw ValidationException::withMessages([
                'start_time' => 'Rentang waktu bertumpang tindih dengan slot jam pelajaran lain.',
            ]);
        }

        $validated['is_active'] = array_key_exists('is_active', $validated)
            ? (bool) $validated['is_active']
            : ($periodSlot?->is_active ?? true);

        return $validated;
    }

    /** Convert a HH:MM or HH:MM:SS time string to minutes since midnight. */
    private function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', substr($time, 0, 5)));

        return ($hours * 60) + $minutes;
    }
}
