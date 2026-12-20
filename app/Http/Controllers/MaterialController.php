<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\MaterialCirculation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaterialController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.materials'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');

        $materials = Material::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['available', 'low_stock'], true), fn ($query) => $query->where('current_stock', '<=', 5))
            ->with(['ledgerEntries', 'attachments', 'circulationItems'])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('materials.index', compact('materials', 'search', 'status'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.materials'), 403);

        return view('materials.create');
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.materials'), 403);

        $validated = $this->validateMaterial($request);

        $material = Material::create($validated);

        // Handle file uploads if any
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('material_attachments', 'public');
                MaterialAttachment::create([
                    'material_id' => $material->id,
                    'filename' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'description' => $request->input('attachment_desc.' . $file->getClientOriginalName(), ''),
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('materials.index')
            ->with('success', 'Bahan berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(Material $material): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.materials'), 403);

        $material->load(['ledgerEntries', 'attachments', 'circulationItems']);

        return view('materials.show', compact('material'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Material $material): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.materials'), 403);

        return view('materials.edit', compact('material'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Material $material): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.materials'), 403);

        $validated = $this->validateMaterial($request, $material);

        $material->update($validated);

        return redirect()->route('materials.index')
            ->with('success', 'Bahan berhasil diperbarui.');
    }

    /**\n     * Validate a material payload.\n     */\n    private function validateMaterial(Request $request, ?Material $material = null): array\n    {\n        return $request->validate([\n            'name' => ['required', 'string', 'max:255'],\n            'code' => ['required', 'string', 'max:50', 'unique:materials,code,' . $material?->getKey()],\n            'unit' => ['required', 'string', 'max:20'],\n            'current_stock' => ['nullable', 'integer', 'min:0'],\n            'minimum_stock' => ['nullable', 'integer', 'min:0'],\n            'description' => ['nullable', 'string'],\n            'attachments' => ['nullable', 'array'],\n        ]);\n    }\n}