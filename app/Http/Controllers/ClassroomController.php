<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    /** Display a searchable, filterable list of classrooms. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.classrooms'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $roomType = $request->query('room_type');

        $classrooms = Classroom::query()
            ->withCount('scheduleOccurrences')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('status', $status === '1'))
            ->when(in_array($roomType, Classroom::ROOM_TYPES, true), fn ($query) => $query->where('room_type', $roomType))
            ->orderBy('code')
            ->get();

        return view('classrooms.index', compact('classrooms', 'search', 'status', 'roomType'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.classrooms'), 403);

        return view('classrooms.create');
    }

    /** Store a new classroom. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.classrooms'), 403);

        Classroom::create($this->validateClassroom($request));

        return redirect()->route('classrooms.index')
            ->with('success', 'Ruang berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(Classroom $classroom): View
    {
        abort_unless(Gate::allows('update.classrooms'), 403);

        return view('classrooms.edit', compact('classroom'));
    }

    /** Update a classroom. */
    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        abort_unless(Gate::allows('update.classrooms'), 403);

        $classroom->update($this->validateClassroom($request, $classroom));

        return redirect()->route('classrooms.index')
            ->with('success', 'Ruang berhasil diperbarui.');
    }

    /** Delete a classroom only when no schedule references it. */
    public function destroy(Classroom $classroom): RedirectResponse
    {
        abort_unless(Gate::allows('delete.classrooms'), 403);

        if ($classroom->schedules()->exists()) {
            return back()->withErrors([
                'classroom' => 'Ruang masih direferensikan oleh jadwal mingguan dan tidak dapat dihapus. Nonaktifkan ruang ini sebagai gantinya.',
            ]);
        }

        if ($classroom->scheduleOccurrences()->exists()) {
            return back()->withErrors([
                'classroom' => 'Ruang masih direferensikan oleh jadwal dan tidak dapat dihapus. Nonaktifkan ruang ini sebagai gantinya.',
            ]);
        }

        $classroom->delete();

        return redirect()->route('classrooms.index')
            ->with('success', 'Ruang berhasil dihapus.');
    }

    /** Deactivate a classroom without deleting the record. */
    public function deactivate(Classroom $classroom): RedirectResponse
    {
        abort_unless(Gate::allows('update.classrooms'), 403);

        $classroom->update(['status' => false]);

        return redirect()->route('classrooms.index')
            ->with('success', 'Ruang berhasil dinonaktifkan.');
    }

    /**
     * Validate a classroom payload.
     *
     * @return array<string, mixed>
     */
    private function validateClassroom(Request $request, ?Classroom $classroom = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('classrooms', 'code')->ignore($classroom?->getKey()),
            ],
            'name' => ['required', 'string', 'max:255'],
            'room_type' => ['required', 'string', Rule::in(Classroom::ROOM_TYPES)],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
