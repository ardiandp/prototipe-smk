<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;

class TeacherPolicy
{
    /** Determine whether the user can list teachers. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view.teachers');
    }

    /** Determine whether the user can view a teacher. */
    public function view(User $user, Teacher $teacher): bool
    {
        return $user->hasPermission('view.teachers');
    }

    /** Determine whether the user can create teachers. */
    public function create(User $user): bool
    {
        return $user->hasPermission('create.teachers');
    }

    /** Determine whether the user can update a teacher. */
    public function update(User $user, Teacher $teacher): bool
    {
        return $user->hasPermission('update.teachers');
    }

    /** Determine whether the user can delete a teacher. */
    public function delete(User $user, Teacher $teacher): bool
    {
        return $user->hasPermission('delete.teachers');
    }

    /** Determine whether the user can restore a teacher. */
    public function restore(User $user, Teacher $teacher): bool
    {
        return $user->hasPermission('delete.teachers');
    }

    /** Determine whether the user can permanently delete a teacher. */
    public function forceDelete(User $user, Teacher $teacher): bool
    {
        return $user->hasPermission('delete.teachers');
    }
}