<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('users')->get();
        return view('roles.index', compact('roles'));
    }

   public function create()
{
    $permisos = Permission::all();
    return view('roles.create', compact('permisos'));
}


   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:roles,name',
        'permissions' => 'nullable|array',
    ]);

    $role = Role::create(['name' => $request->name]);

    if ($request->has('permissions')) {
        $role->syncPermissions($request->permissions);
    }

    return redirect()->route('roles.index')->with('success', 'Rol creado con permisos correctamente.');
}


    public function edit(Role $role)
{
    $users = User::all();
    $roleUsers = $role->users->pluck('id')->toArray(); // si tienes una relación Role → users
    $permisos = Permission::all();

    return view('roles.edit', compact('role', 'users', 'roleUsers', 'permisos'));
}

    public function update(Request $request, Role $role)
{
    $role->update(['name' => $request->name]);

    // Actualizar permisos
    $role->syncPermissions($request->permissions ?? []);

    // Actualizar usuarios
    $role->users()->sync($request->user_ids ?? []);

    return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
}


    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
