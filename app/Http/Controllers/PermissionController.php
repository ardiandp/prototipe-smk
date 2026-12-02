<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermissionController extends Controller
{
    /** Display permissions. */
    public function index(): View
    {
        $this->authorize('viewAny', Permission::class);

        $permissions = Permission::withCount('roles')->orderBy('module')->orderBy('name')->get();

        return view('permissions.index', compact('permissions'));
    }

    /** Show the create form. */
    public function create(): View
    {
        $this->authorize('create', Permission::class);

        return view('permissions.create');
    }

    /** Store a new permission. */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Permission::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:permissions,name'],
            'module' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Permission::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'], '.'),
            'module' => $validated['module'],
            'guard_name' => 'web',
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil ditambahkan.');
    }

    /** Show the edit form. */
    public function edit(Permission $permission): View
    {
        $this->authorize('update', $permission);

        return view('permissions.edit', compact('permission'));
    }

    /** Update a permission. */
    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $this->authorize('update', $permission);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('permissions', 'name')->ignore($permission->id)],
            'module' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $permission->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'], '.'),
            'module' => $validated['module'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil diperbarui.');
    }

    /** Delete an unused permission. */
    public function destroy(Permission $permission): RedirectResponse
    {
        $this->authorize('delete', $permission);

        if ($permission->roles()->exists()) {
            return back()->withErrors(['permission' => 'Permission masih dipakai oleh role dan tidak dapat dihapus.']);
        }

        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil dihapus.');
    }
}
