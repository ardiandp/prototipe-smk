<?php

namespace Database\Seeders;

use App\Models\MaterialLedger;
use App\Models\Material;
use App\Models\WorkOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterialLedgerSeeder extends Seeder
{
    public function run(): void
    {
        $materials = Material::all()->pluck('id');
        $workOrders = WorkOrder::all()->pluck('id');
        $teachers = User::where('role', 'teacher')->pluck('id');

        $ledgerEntries = [
            [
                'material_id' => $materials->first(),
                'work_order_id' => $workOrders->first(),
                'teacher_id' => $teachers->first(),
                'type' => 'issue',
                'quantity' => 10,
                'balance_after' => 90,
                'reason' => 'Persediaan awal produksi',
            ],
            [
                'material_id' => $materials->random(),
                'work_order_id' => null,
                'teacher_id' => $teachers->random(),
                'type' => 'return',
                'quantity' => 5,
                'balance_after' => 105,
                'reason' => 'Pengembalian sisa material',
            ],
        ];

        foreach ($ledgerEntries as $ledgerEntry) {
            MaterialLedger::create($ledgerEntry);
        }
    }
}