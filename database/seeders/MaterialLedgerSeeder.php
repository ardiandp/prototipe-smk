<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\MaterialLedger;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class MaterialLedgerSeeder extends Seeder
{
    public function run(): void
    {
        $materials = Material::query()->orderBy('id')->pluck('id');
        $workOrders = WorkOrder::query()->orderBy('id')->pluck('id');
        $teachers = User::query()->orderBy('id')->pluck('id');
        $firstTeacher = $teachers->first();
        $secondTeacher = $teachers->get(1, $firstTeacher);

        MaterialLedger::query()->delete();

        $ledgerEntries = [
            [
                'material_id' => $materials->first(),
                'work_order_id' => $workOrders->first(),
                'teacher_id' => $firstTeacher,
                'type' => 'issue',
                'quantity' => 10,
                'balance_after' => 90,
                'reason' => 'Persediaan awal produksi',
            ],
            [
                'material_id' => $materials->get(1, $materials->first()),
                'work_order_id' => null,
                'teacher_id' => $secondTeacher,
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
