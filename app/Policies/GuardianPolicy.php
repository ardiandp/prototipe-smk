<?php

namespace App\Policies;

use App\Models\Guardian;
use App\Models\User;

class GuardianPolicy
{
    /** Determine whether the user can list guardians. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view.guardians');
    }

    /** Determine whether the user can view a guardian. */
    public function view(User $user, Guardian $guardian): bool
    {
        return $user->hasPermission('view.guardians');
    }

    /** Determine whether the user can create guardians. */
    public function create(User $user): bool
    {
        return $user->hasPermission('create.guardians');
    }

    /** Determine whether the user can update a guardian. */
    public function update(User $user, Guardian $guardian): bool
    {
        return $user->hasPermission('update.guardians');
    }

    /** Determine whether the user can delete a guardian. */
    public function delete(User $user, Guardian $guardian): bool
    {
        return $user->hasPermission('delete.guardians');
    }

    /** Determine whether the user can restore a guardian. */
    public function restore(User $user, Guardian $guardian): bool
    {
        return $user->hasPermission('delete.guardians');
    }

    /** Determine whether the user can permanently delete a guardian. */
    public function forceDelete(User $user, Guardian $guardian): bool
    {
        return $user->hasPermission('delete.guardians');
    }
}