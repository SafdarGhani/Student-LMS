<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    // Show form to assign permissions
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.permissions.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    // Update role permissions
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'array|required',
        ]);

        // Sync permissions (replace old ones with new)
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.permissions.edit', $role->id)
                         ->with('success', 'Permissions updated successfully.');
    }
}
