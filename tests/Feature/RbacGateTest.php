<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RbacGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_any_user(): void
    {
        Role::factory()->create(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $this->assertTrue(Gate::allows('viewAny', User::class));
    }

    public function test_regular_user_cannot_view_any_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->assertFalse(Gate::allows('viewAny', User::class));
    }

    public function test_admin_can_view_any_user_profile(): void
    {
        Role::factory()->create(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $target = User::factory()->create();

        $this->actingAs($admin);

        $this->assertTrue(Gate::allows('view', $target));
    }

    public function test_principal_can_view_any_user_profile(): void
    {
        Role::factory()->create(['name' => 'principal']);
        $principal = User::factory()->create();
        $principal->assignRole('principal');
        $target = User::factory()->create();

        $this->actingAs($principal);

        $this->assertTrue(Gate::allows('view', $target));
    }

    public function test_user_can_update_own_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->assertTrue(Gate::allows('update', $user));
    }

    public function test_user_cannot_update_other_user_profile(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user);

        $this->assertFalse(Gate::allows('update', $other));
    }

    public function test_only_admin_can_delete_user(): void
    {
        Role::factory()->create(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $target = User::factory()->create();

        $this->actingAs($admin);

        $this->assertTrue(Gate::allows('delete', $target));
    }
}
