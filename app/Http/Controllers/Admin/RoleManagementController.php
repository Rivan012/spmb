<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class RoleManagementController extends Controller
{
    /**
     * Display roles and permissions management page.
     */
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->get();
        $permissions = Permission::all()->groupBy('group');

        return Inertia::render('Admin/Roles/Index', compact('roles', 'permissions'));
    }

    /**
     * Store a new role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:7'],
        ]);

        Role::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
            'color' => $validated['color'],
        ]);

        return back()->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Update a role.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:7'],
        ]);

        $role->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
            'color' => $validated['color'],
        ]);

        return back()->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role)
    {
        if ($role->slug === 'admin') {
            return back()->with('error', 'Role Admin tidak dapat dihapus.');
        }

        $role->delete();

        return back()->with('success', 'Role berhasil dihapus.');
    }

    /**
     * Update permissions for a role.
     */
    public function updatePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return back()->with('success', "Permissions untuk role {$role->name} berhasil diperbarui.");
    }

    /**
     * Store a new permission.
     */
    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
            'group' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Permission::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'group' => $validated['group'],
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Permission berhasil ditambahkan.');
    }

    /**
     * Delete a permission.
     */
    public function destroyPermission(Permission $permission)
    {
        $permission->delete();

        return back()->with('success', 'Permission berhasil dihapus.');
    }
}
