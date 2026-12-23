<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TefaUnit;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request): View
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
            ->get();

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.index', compact('workOrders', 'search', 'status', 'products', 'tefaUnits'));
    }

    /** Show the create form. */
    public function create(): View
    {
        abort_unless(Gate::allows('create.work_orders'), 403);

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.create', compact('products', 'tefaUnits'));
    }

    /** Store a new resource in storage. */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Gate::allows('create.work_orders'), 403);

        $validated = $this->validateWorkOrder($request);

        $workOrder = WorkOrder::create($validated);

        return redirect()->route('work_orders.show', $workOrder)
            ->with('success', 'Order kerja berhasil dibuat.');
    }

    /** Show the specified resource. */
    public function show(WorkOrder $workOrder): View
    {
        abort_unless(Gate::allows('view.work_orders'), 403);

        $workOrder->load(['product', 'tefaUnit', 'customer', 'taskAssignments']);

        return view('work_orders.show', compact('workOrder'));
    }

    /** Show the edit form for the specified resource. */
    public function edit(WorkOrder $workOrder): View
    {
        abort_unless(Gate::allows('update.work_orders'), 403);

        $products = Product::active()->get();
        $tefaUnits = TefaUnit::active()->get();

        return view('work_orders.edit', compact('workOrder', 'products', 'tefaUnits'));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        abort_unless(Gate::allows('update.work_orders'), 403);

        $validated = $this->validateWorkOrder($request, $workOrder);

        $workOrder->update($validated);

        return redirect()->route('work_orders.show', $workOrder)
            ->with('success', 'Order kerja berhasil diperbarui.');
    }

    /**
     * Validate a work order payload.
     *
     * @return array<string, mixed>
     */
    private function validateWorkOrder(Request $request, ?WorkOrder $workOrder = null): array
    {
        return $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'tefa_unit_id' => ['required', 'exists:tefa_units,id'],
            'customer_id' => ['nullable', 'exists:users,id'],
            'order_number' => ['required', 'string', 'max:50', 'unique:work_orders,order_number,'.$workOrder?->getKey()],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:draft,pending,approved,in_production,completed,cancelled'],
        ]);
    }
}
