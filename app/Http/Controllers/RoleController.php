<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;


class RoleController extends Controller
{
    public function index()
    {
        $data = Role::latest()->get();
        $menu = 'role';

        return view('roles.index', [
            'data' => $data,
            'menu' => $menu
        ]);
    }

    public function create()
    {
        $menu = 'role';

        return view('roles.create', [
            'menu' => $menu
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:50'
        ]);

        Role::create([
            'role' => $request->role
        ]);

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan');
    }

    public function show(Role $role)
    {
        $menu = 'role';

        return view('roles.show', [
            'role' => $role,
            'menu' => $menu
        ]);
    }

    public function edit(Role $role)
    {
        $menu = 'role';

        return view('roles.edit', [
            'role' => $role,
            'menu' => $menu
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'role' => 'required|string|max:50'
        ]);

        $role->update([
            'role' => $request->role
        ]);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diupdate');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus');
    }
}
