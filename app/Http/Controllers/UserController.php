<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /** Display application users. */
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('roles')->orderBy('name')->paginate(15);

        return view('users.index', compact('users'));
    }

    /** Show the edit form for a user. */
    public function edit(User $user): View
    {
        Gate::authorize('update.users');
        $this->authorize('update', $user);

        $user->load('roles');
        $roles = Role::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    /** Update a user and their roles. */
    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update.users');
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'active' => ['required', 'boolean'],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        if ($request->user()->is($user) && ! $validated['active']) {
            return back()->withErrors(['active' => 'Anda tidak dapat menonaktifkan akun sendiri.'])->withInput();
        }

        $emailChanged = $user->email !== $validated['email'];

        DB::transaction(function () use ($user, $validated, $emailChanged): void {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'active' => $validated['active'],
                'email_verified_at' => $emailChanged ? null : $user->email_verified_at,
            ]);

            $user->roles()->sync($validated['roles'] ?? []);
        });

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }
}
