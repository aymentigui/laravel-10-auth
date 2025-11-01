<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        return Role::with('permissions')->paginate(20);
    }

    public function show($id)
    {
        return Role::with('permissions')->findOrFail($id);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|unique:roles,name',
            'permissions'=>'array'
        ]);

        $role = Role::create(['name'=>$data['name']]);
        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return response()->json($role->load('permissions'),201);
    }

    public function update(Request $r, $id)
    {
        $role = Role::findOrFail($id);
        $data = $r->validate([
            'name'=>'sometimes|string|unique:roles,name,'.$role->id,
            'permissions'=>'array'
        ]);

        if (isset($data['name'])) $role->name = $data['name'];
        $role->save();

        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        return $role->load('permissions');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(['message'=>'Supprimé']);
    }
}
