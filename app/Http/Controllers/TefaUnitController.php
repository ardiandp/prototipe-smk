<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TefaUnit;
use App\Models\Competency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TefaUnitController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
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
            ->paginate(15)
            ->withQueryString();

        return view('tefa_units.index', compact('tefaUnits', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.tefa_units'), 403);

        $competencies = Competency::active()->orderBy('name')->get();

        return view('tefa_units.create', compact('competencies'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.tefa_units'), 403);

        $validated = $this->validateTefaUnit($request);

        TefaUnit::create($validated);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(TefaUnit $tefaUnit): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.tefa_units'), 403);

        $tefaUnit->load(['competency', 'products', 'tefaTasks']);

        return view('tefa_units.show', compact('tefaUnit'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(TefaUnit $tefaUnit): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $competencies = Competency::active()->orderBy('name')->get();

        return view('tefa_units.edit', compact('tefaUnit', 'competencies'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, TefaUnit $tefaUnit): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $validated = $this->validateTefaUnit($request, $tefaUnit);

        $tefaUnit->update($validated);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil diperbarui.');
    }

    /** Deactivate a TEFA unit. */
    public function deactivate(TefaUnit $tefaUnit): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.tefa_units'), 403);

        $tefaUnit->update(['status' => 'inactive']);

        return redirect()->route('tefa_units.index')
            ->with('success', 'Unit TEFA berhasil dinonaktifkan.');
    }

    /**\n     * Validate a tefa unit payload.\n     */\n    private function validateTefaUnit(Request $request, ?TefaUnit $tefaUnit = null): array\n    {\n        return $request->validate([\n            'competency_id' => ['required', 'exists:competencies,id'],\n            'name' => ['required', 'string', 'max:255'],\n            'description' => ['nullable', 'string'],\n            'code' => ['required', 'string', 'max:50', 'unique:tefa_units,code,' . $tefaUnit?->getKey()],\n            'capacity' => ['nullable', 'integer', 'min:1'],\n            'status' => ['required', 'string', 'in:active,inactive,planned'],\n        ]);\n    }\n}