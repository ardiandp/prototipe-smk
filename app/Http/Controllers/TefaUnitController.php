<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\TefaUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TefaUnitController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
    {
        abort_unless(Gate::allows('view.tefa_units'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $tefaUnits = TefaUnit::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive', 'planned'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->get();

        return view('tefa_units.index', compact('tefaUnits', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.tefa_units'), 403);

        $competencies = Competency::active()->orderBy('name')->get();

        return view('tefa_units.create', compact('competencies'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.tefa_units'), 403);

        $validated = $this->validateTefaUnit($request);

        TefaUnit::create($validated);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(TefaUnit $tefaUnit): View
    {
        abort_unless(Gate::allows('view.tefa_units'), 403);

        $tefaUnit->load(['competency', 'products', 'tefaTasks']);

        return view('tefa_units.show', compact('tefaUnit'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(TefaUnit $tefaUnit): View
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $competencies = Competency::active()->orderBy('name')->get();

        return view('tefa_units.edit', compact('tefaUnit', 'competencies'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, TefaUnit $tefaUnit): RedirectResponse
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $validated = $this->validateTefaUnit($request, $tefaUnit);

        $tefaUnit->update($validated);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil diperbarui.');
    }

    /** Deactivate a TEFA unit. */
    public function deactivate(TefaUnit $tefaUnit): RedirectResponse
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $tefaUnit->update(['status' => 'inactive']);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil dinonaktifkan.');
    }

    /**
     * Validate a TEFA unit payload.
     *
     * @return array<string, mixed>
     */
    private function validateTefaUnit(Request $request, ?TefaUnit $tefaUnit = null): array
    {
        return $request->validate([
            'competency_id' => ['required', 'exists:competencies,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'code' => ['required', 'string', 'max:50', 'unique:tefa_units,code,'.$tefaUnit?->getKey()],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:active,inactive,planned'],
        ]);
    }
}
