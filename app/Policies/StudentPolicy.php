<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    /** Determine whether the user can list students. */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view.students');
    }

    /** Determine whether the user can view a student. */
    public function view(User $user, Student $student): bool
    {
        return $user->hasPermission('view.students');
    }

    /** Determine whether the user can create students. */
    public function create(User $user): bool
    {
        return $user->hasPermission('create.students');
    }

    /** Determine whether the user can update a student. */
    public function update(User $user, Student $student): bool
    {
        return $user->hasPermission('update.students');
    }

    /** Determine whether the user can delete a student. */
    public function delete(User $user, Student $student): bool
    {
        return $user->hasPermission('delete.students');
    }

    /** Determine whether the user can restore a student. */
    public function restore(User $user, Student $student): bool
    {
        return $user->hasPermission('delete.students');
    }

    /** Determine whether the user can permanently delete a student. */
    public function forceDelete(User $user, Student $student): bool
    {
        return $user->hasPermission('delete.students');
    }
}