<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SqliteReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_sqlite_connection_is_usable(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertSame(1, DB::selectOne('select 1 as value')->value);
    }

    public function test_foreign_key_constraints_are_enforced(): void
    {
        $this->assertTrue((bool) config('database.connections.sqlite.foreign_key_constraints'));
        $this->assertSame(1, DB::selectOne('pragma foreign_keys')->foreign_keys);

        Schema::create('fk_parent_test', function ($table) {
            $table->id();
        });

        Schema::create('fk_child_test', function ($table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('fk_parent_test');
        });

        try {
            DB::table('fk_child_test')->insert(['parent_id' => 999]);
            $this->fail('Invalid foreign key was accepted.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('FOREIGN KEY constraint failed', $exception->getMessage());
        } finally {
            Schema::dropIfExists('fk_child_test');
            Schema::dropIfExists('fk_parent_test');
        }
    }

    public function test_existing_migrations_run_on_empty_sqlite_database(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('roles'));
        $this->assertTrue(Schema::hasTable('permissions'));
        $this->assertTrue(Schema::hasTable('school_profiles'));
        $this->assertTrue(Schema::hasTable('academic_years'));
        $this->assertTrue(Schema::hasTable('semesters'));
    }
}
