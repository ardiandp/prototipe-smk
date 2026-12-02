<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacManagementTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName): User
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }

    public function test_admin_can_assign_roles_to_a_user(): void
    {
        $admin = $this->userWithRole('admin');
        $target = User::factory()->create();
        $teacherRole = Role::where('name', 'teacher')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'active' => 1,
            'roles' => [$teacherRole->id],
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertTrue($target->fresh()->hasRole('teacher'));
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = $this->userWithRole('admin');

        $response = $this->actingAs($admin)
            ->from(route('users.edit', $admin))
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'active' => 0,
                'roles' => $admin->roles->pluck('id')->all(),
            ]);

        $response->assertRedirect(route('users.edit', $admin));
        $response->assertSessionHasErrors('active');
        $this->assertTrue($admin->fresh()->active);
    }

    public function test_admin_can_update_role_permissions(): void
    {
        $admin = $this->userWithRole('admin');
        $curriculum = Role::where('name', 'curriculum')->firstOrFail();
        $permission = Permission::where('name', 'create.academic-years')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('roles.update', $curriculum), [
            'name' => $curriculum->name,
            'description' => $curriculum->description,
            'permissions' => [$permission->id],
        ]);

        $response->assertRedirect(route('roles.index'));
        $this->assertSame(
            [$permission->id],
            $curriculum->fresh()->permissions->pluck('id')->all()
        );
    }

    public function test_admin_can_create_and_delete_unused_permission(): void
    {
        $admin = $this->userWithRole('admin');

        $createResponse = $this->actingAs($admin)->post(route('permissions.store'), [
            'name' => 'view.library-books',
            'module' => 'library',
            'description' => 'Melihat daftar buku perpustakaan',
        ]);

        $createResponse->assertRedirect(route('permissions.index'));

        $permission = Permission::where('name', 'view.library-books')->firstOrFail();

        $deleteResponse = $this->actingAs($admin)->delete(route('permissions.destroy', $permission));

        $deleteResponse->assertRedirect(route('permissions.index'));
        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_permission_attached_to_role_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole('admin');
        $permission = Permission::where('name', 'view.users')->firstOrFail();

        $response = $this->actingAs($admin)
            ->from(route('permissions.index'))
            ->delete(route('permissions.destroy', $permission));

        $response->assertRedirect(route('permissions.index'));
        $response->assertSessionHasErrors('permission');
        $this->assertDatabaseHas('permissions', ['id' => $permission->id]);
    }

    public function test_teacher_cannot_update_roles_or_permissions(): void
    {
        $teacher = $this->userWithRole('teacher');
        $role = Role::where('name', 'teacher')->firstOrFail();
        $permission = Permission::where('name', 'view.users')->firstOrFail();

        $this->actingAs($teacher)
            ->put(route('roles.update', $role), ['name' => $role->name])
            ->assertForbidden();

        $this->actingAs($teacher)
            ->put(route('permissions.update', $permission), [
                'name' => $permission->name,
                'module' => $permission->module,
            ])
            ->assertForbidden();
    }
}
