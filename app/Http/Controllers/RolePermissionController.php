<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Role;
use App\Models\Permission;

class RolePermissionController extends Controller
{
    public function index() {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('admin.permissions.index', compact('roles', 'permissions'));
    }

    public function update(Request $request, Role $role) {
    
        $role->permissions()->sync($request->permissions);
        
        return back()->with('success', "Permissions updated for {$role->name}");
    }

    public function editRole(Request $request, $id) {

        $request->validate([
            'name' => 'required|unique:roles,name,' . $request->role_id
        ]);
    
        $role = Role::findOrFail($id);

        $role->name = $request->name;

        if($role->update())
        {
            return response()->json([
                'status' => 200,
                'message' => 'Role update successfully!',
                'redirect_url' => route('roles.index')
            ]);
        }
    }

    public function destroy(Role $role) {
        $role->delete();
        return back()->with('success', 'Role deleted successfully');
    }
}
