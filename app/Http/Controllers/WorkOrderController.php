<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Models\Product;
use App\Models\TefaUnit;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class WorkOrderController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.work_orders'), 403);

        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $productId = $request->query('product_id');
        $tefaUnitId = $request->query('tefa_unit_id');

        $workOrders = WorkOrder::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($productId !== '', fn ($query) => $query->where('product_id', $productId))
            ->when($tefaUnitId !== '', fn ($query) => $query->where('tefa_unit_id', $tefaUnitId))
            ->when(in_array($status, ['draft', 'pending', 'approved', 'in_production', 'completed', 'cancelled'], true), fn ($query) => $query->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.index', compact('workOrders', 'search', 'status', 'products', 'tefaUnits'));
    }

    /** Show the create form. */
    public function create(): \Illuminate\View\View
    {
        abort_unless(Gate::allows('create.work_orders'), 403);

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.create', compact('products', 'tefaUnits'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('create.work_orders'), 403);

        $validated = $this->validateWorkOrder($request);

        $workOrder = WorkOrder::create($validated);

        return redirect()->route('work_orders.show', $workOrder)
            ->with('success', 'Order kerja berhasil dibuat.');
    }

    /** Show the specified resource. */
    public function show(WorkOrder $workOrder): \Illuminate\View\View
    {
        abort_unless(Gate::allows('view.work_orders'), 403);

        $workOrder->load(['product', 'tefaUnit', 'customer', 'taskAssignments']);

        return view('work_orders.show', compact('workOrder'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(WorkOrder $workOrder): \Illuminate\View\View
    {
        abort_unless(Gate::allows('update.work_orders'), 403);

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.edit', compact('workOrder', 'products', 'tefaUnits'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, WorkOrder $workOrder): \Illuminate\Http\RedirectResponse
    {
        abort_unless(Gate::allows('update.work_orders'), 403);

        $validated = $this->validateWorkOrder($request, $workOrder);

        $workOrder->update($validated);

        return redirect()->route('work_orders.show', $workOrder)
            ->with('success', 'Order kerja berhasil diperbarui.');
    }

    /**\n     * Validate a work order payload.\n     */\n    private function validateWorkOrder(Request $request, ?WorkOrder $workOrder = null): array\n    {\n        return $request->validate([\n            'product_id' => ['required', 'exists:products,id'],\n            'tefa_unit_id' => ['required', 'exists:tefa_units,id'],\n            'customer_id' => ['nullable', 'exists:users,id'],\n            'order_number' => ['required', 'string', 'max:50', 'unique:work_orders,order_number,' . $workOrder?->getKey()],\n            'description' => ['nullable', 'string'],\n            'quantity' => ['required', 'integer', 'min:1'],\n            'status' => ['required', 'string', 'in:draft,pending,approved,in_production,completed,cancelled'],\n        ]);\n    }\n}