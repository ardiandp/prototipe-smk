<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MaterialLedger;
use App\Models\Material;
use App\Models\WorkOrder;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaterialLedgerController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.material_ledger'), 403);

        $search = trim((string) $request->query('q'));
        $type = $request->query('type');
        $materialId = $request->query('material_id');

        $ledger = MaterialLedger::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reason', 'like', "%{$search}%")
                        ->orWhereHas('material', fn ($q) => $q->where('name', 'like', "%{$search%")));
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($materialId !== '', fn ($query) => $query->where('material_id', $materialId))
            ->with(['material', 'teacher'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $materials = Material::active()->get();

        return view('material_ledger.index', compact('ledger', 'search', 'type', 'materials'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.material_ledger'), 403);

        $materials = Material::where('current_stock', '<=', 10)->get();

        return view('material_ledger.create', compact('materials'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.material_ledger'), 403);

        $validated = $this->validateMaterialLedger($request);

        MaterialLedger::create($validated);

        // Update material stock
        if ($validated['type'] === 'issue') {
            Material::where('id', $validated['material_id'])->decrement('current_stock', $validated['quantity']);
        } elseif ($validated['type'] === 'return') {
            Material::where('id', $validated['material_id'])->increment('current_stock', $validated['quantity']);
        }

        return redirect()->route('material_ledger.index')
            ->with('success', 'Catatan materi berhasil disimpan.');
    }

    /** Show the specified resource. */
    public function show(MaterialLedger $materialLedger): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.material_ledger'), 403);

        $materialLedger->load(['material', 'teacher']);

        return view('material_ledger.show', compact('materialLedger'));
    }

    /**\n     * Validate a material ledger payload.\n     */\n    private function validateMaterialLedger(Request $request): array\n    {\n        return $request->validate([\n            'material_id' => ['required', 'exists:materials,id'],\n            'work_order_id' => ['nullable', 'exists:work_orders,id'],\n            'teacher_id' => ['nullable', 'exists:users,id'],\n            'type' => ['required', 'string', 'in:issue,return,adjustment'],\n            'quantity' => ['required', 'integer', 'min:1'],\n            'reason' => ['nullable', 'string'],\n        ]);\n    }\n}