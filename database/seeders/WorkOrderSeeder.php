<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\TefaUnit;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class WorkOrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->orderBy('id')->pluck('id');
        $tefaUnits = TefaUnit::query()->orderBy('id')->pluck('id');
        $customers = User::query()->orderBy('id')->pluck('id');
        $firstCustomer = $customers->first();
        $secondCustomer = $customers->get(1, $firstCustomer);

        $workOrders = [
            [
                'product_id' => $products->first(),
                'tefa_unit_id' => $tefaUnits->first(),
                'customer_id' => $firstCustomer,
                'order_number' => 'TEFA-2024-001',
                'description' => 'Pembuatan seragam sekolah kelas X',
                'quantity' => 50,
                'status' => 'approved',
            ],
            [
                'product_id' => $products->get(1, $products->first()),
                'tefa_unit_id' => $tefaUnits->get(1, $tefaUnits->first()),
                'customer_id' => $secondCustomer,
                'order_number' => 'TEFA-2024-002',
                'description' => 'Pembuatan seragam kelas XI',
                'quantity' => 40,
                'status' => 'in_production',
            ],
        ];

        foreach ($workOrders as $workOrder) {
            WorkOrder::query()->updateOrCreate(['order_number' => $workOrder['order_number']], $workOrder);
        }
    }
}
