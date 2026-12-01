<?php

namespace Tests\Unit;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_role(): void
    {
        $user = User::factory()->create();
        Role::factory()->create(['name' => 'admin']);

        $user->assignRole('admin');

        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('principal'));
    }

    public function test_user_can_have_permission_through_role(): void
    {
        $user = User::factory()->create();
        $permission = Permission::factory()->create(['name' => 'view.users']);
        $role = Role::factory()->create(['name' => 'admin']);
        $role->permissions()->attach($permission);

        $user->assignRole('admin');

        $this->assertTrue($user->hasPermission('view.users'));
        $this->assertFalse($user->hasPermission('delete.users'));
    }

    public function test_role_can_have_multiple_permissions(): void
    {
        $role = Role::factory()->create(['name' => 'admin']);
        $permissions = Permission::factory()->count(3)->create();

        $role->permissions()->sync($permissions);

        $this->assertCount(3, $role->permissions);
        $this->assertTrue($role->permissions->contains('name', $permissions->first()->name));
    }

    public function test_all_permissions_are_unique_across_roles(): void
    {
        $user = User::factory()->create();
        $permission = Permission::factory()->create(['name' => 'view.users']);
        $role = Role::factory()->create(['name' => 'admin']);
        $role->permissions()->attach($permission);

        $user->assignRole('admin');
        $user->assignRole('admin'); // duplicate assignment must not duplicate permission

        $this->assertCount(1, $user->allPermissions());
        $this->assertTrue($user->allPermissions()->contains('name', 'view.users'));
    }
}
