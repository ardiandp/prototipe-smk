<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TefaUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.products'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $tefaUnitId = $request->query('tefa_unit_id');

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($tefaUnitId !== '', fn ($query) => $query->where('tefa_unit_id', $tefaUnitId))
            ->when(in_array($status, ['available', 'out_of_stock', 'discontinued'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $tefaUnits = TefaUnit::active()->get();

        return view('products.index', compact('products', 'search', 'status', 'tefaUnits'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.products'), 403);

        $tefaUnits = TefaUnit::active()->orderBy('name')->get();

        return view('products.create', compact('tefaUnits'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.products'), 403);

        $validated = $this->validateProduct($request);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /** Show the specified resource. */
    public function show(Product $product): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.products'), 403);

        $product->load(['tefaUnit', 'workOrders', 'taskAssignments']);

        return view('products.show', compact('product'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(Product $product): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.products'), 403);

        $tefaUnits = TefaUnit::active()->get();

        return view('products.edit', compact('product', 'tefaUnits'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, Product $product): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.products'), 403);

        $validated = $this->validateProduct($request, $product);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**\n     * Validate a product payload.\n     */\n    private function validateProduct(Request $request, ?Product $product = null): array\n    {\n        return $request->validate([\n            'tefa_unit_id' => ['required', 'exists:tefa_units,id'],\n            'name' => ['required', 'string', 'max:255'],\n            'code' => ['required', 'string', 'max:50', 'unique:products,code,' . $product?->getKey()],\n            'description' => ['nullable', 'string'],\n            'base_price' => ['nullable', 'numeric', 'min:0'],\n            'stock' => ['nullable', 'integer', 'min:0'],\n            'status' => ['required', 'string', 'in:available,out_of_stock,discontinued'],\n        ]);\n    }\n}