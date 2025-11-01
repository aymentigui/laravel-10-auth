<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $q = User::query()->with('roles');
        if ($s = $r->get('search')) {
            $q->where(function($qq) use ($s){
                $qq->where('name','like',"%$s%")
                   ->orWhere('email','like',"%$s%");
            });
        }
        return $q->paginate(20);
    }

    public function show($id) { return User::with('roles')->findOrFail($id); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:8',
            'roles'=>'array'
        ]);

        $user = User::create($data);
        if (!empty($data['roles'])) $user->syncRoles($data['roles']);

        return response()->json($user->load('roles'),201);
    }

    public function update(Request $r, $id)
    {
        $user = User::findOrFail($id);
        $data = $r->validate([
            'name'=>'sometimes|string|max:255',
            'email'=>'sometimes|email|unique:users,email,'.$user->id,
            'password'=>'sometimes|min:8',
            'roles'=>'array'
        ]);

        $user->fill($data);
        $user->save();

        if (isset($data['roles'])) $user->syncRoles($data['roles']);

        return $user->load('roles');
    }

    public function destroy($id)
    {
        $u = User::findOrFail($id);
        $u->delete();
        return response()->json(['message'=>'Supprimé']);
    }
}
