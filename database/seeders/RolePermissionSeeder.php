<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissionNames = ['view.users', 'create.users', 'update.users', 'delete.users'];

        foreach ($permissionNames as $name) {
            Permission::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web', 'description' => 'Permission ' . $name]
            );
        }

        $allPermissions = Permission::whereIn('name', $permissionNames)->get();

        Role::firstOrCreate(
            ['name' => 'admin'],
            ['guard_name' => 'web', 'description' => 'Administrator']
        )->permissions()->sync($allPermissions);

        Role::firstOrCreate(
            ['name' => 'principal'],
            ['guard_name' => 'web', 'description' => 'Kepala Sekolah']
        )->permissions()->sync([Permission::where('name', 'view.users')->first()]);

        // Assign admin role to the test user created by DatabaseSeeder
        $testUser = User::where('email', 'test@example.com')->first();

        if ($testUser) {
            $testUser->assignRole('admin');
        }
    }
}
