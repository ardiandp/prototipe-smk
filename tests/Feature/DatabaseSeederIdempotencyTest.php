<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_can_be_run_twice_without_duplicating_demo_records(): void
    {
        $tables = [
            'tefa_units' => 3,
            'products' => 3,
            'materials' => 3,
            'work_orders' => 2,
            'task_assignments' => 2,
            'material_ledger' => 2,
        ];

        $this->seed();

        foreach ($tables as $table => $expectedCount) {
            $this->assertSame($expectedCount, DB::table($table)->count(), "Unexpected {$table} count after first seed.");
        }

        $this->seed();

        foreach ($tables as $table => $expectedCount) {
            $this->assertSame($expectedCount, DB::table($table)->count(), "Unexpected {$table} count after second seed.");
        }
    }
}
