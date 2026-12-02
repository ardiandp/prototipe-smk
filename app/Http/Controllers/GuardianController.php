<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuardianController extends Controller
{
    /** Display a searchable list of guardians. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.guardians'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $guardians = Guardian::query()
            ->withCount('students')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, Guardian::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderBy('full_name')
            ->paginate(15)
            ->withQueryString();

        return view('guardians.index', compact('guardians', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.guardians'), 403);

        return view('guardians.create');
    }

    /** Store a new guardian. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.guardians'), 403);

        Guardian::create($this->validateGuardian($request));

        return redirect()->route('guardians.index')
            ->with('success', 'Wali berhasil ditambahkan.');
    }

    /** Show a guardian with their linked students. */
    public function show(Guardian $guardian): View
    {
        abort_unless(Gate::allows('view.guardians'), 403);

        $guardian->load('students');

        return view('guardians.show', compact('guardian'));
    }

    /** Show the edit form. */
    public function edit(Guardian $guardian): View
    {
        abort_unless(Gate::allows('update.guardians'), 403);

        return view('guardians.edit', compact('guardian'));
    }

    /** Update a guardian. */
    public function update(Request $request, Guardian $guardian): RedirectResponse
    {
        abort_unless(Gate::allows('update.guardians'), 403);

        $guardian->update($this->validateGuardian($request, $guardian));

        return redirect()->route('guardians.index')
            ->with('success', 'Data wali berhasil diperbarui.');
    }

    /** Delete a guardian that has no linked students. */
    public function destroy(Guardian $guardian): RedirectResponse
    {
        abort_unless(Gate::allows('delete.guardians'), 403);

        if ($guardian->students()->exists()) {
            return back()->withErrors([
                'guardian' => 'Wali masih terhubung dengan siswa dan tidak dapat dihapus.',
            ]);
        }

        $guardian->delete();

        return redirect()->route('guardians.index')
            ->with('success', 'Wali berhasil dihapus.');
    }

    /**
     * Validate a guardian payload.
     *
     * @return array<string, mixed>
     */
    private function validateGuardian(Request $request, ?Guardian $guardian = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('guardians', 'email')->ignore($guardian?->getKey()),
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:'.implode(',', Guardian::STATUSES)],
        ]);
    }
}