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
        $products = Product::all()->pluck('id');
        $tefaUnits = TefaUnit::all()->pluck('id');
        $customers = User::query()->pluck('id');
        $firstCustomer = $customers->first();
        $randomCustomer = $customers->isNotEmpty() ? $customers->random() : null;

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
                'product_id' => $products->random(),
                'tefa_unit_id' => $tefaUnits->random(),
                'customer_id' => $randomCustomer,
                'order_number' => 'TEFA-2024-002',
                'description' => 'Pembuatan seragam kelas XI',
                'quantity' => 40,
                'status' => 'in_production',
            ],
        ];

        foreach ($workOrders as $workOrder) {
            WorkOrder::create($workOrder);
        }
    }
}
