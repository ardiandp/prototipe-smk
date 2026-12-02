<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view.roles');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasPermission('view.roles');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('create.roles');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->hasPermission('update.roles');
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->hasPermission('delete.roles');
    }
}
