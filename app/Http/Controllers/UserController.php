<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index()
    {
        $data = User::with('role')->get();
        return view('user.index', ['data' => $data, 'menu' => 'users']);
    }

    public function create()
    {
        $roles = Role::all();
        return view('user.create', ['roles' => $roles, 'menu' => 'users']);
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'Username' => $request->Username,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('user.index');
    }

    public function show($id)
    {
        $data = User::with('role')->findOrFail($id);
        return view('user.show', ['data' => $data, 'menu' => 'users']);
    }

    public function edit($id)
    {
        $data = User::findOrFail($id);
        $roles = Role::all();

        return view('user.edit', [
            'data' => $data,
            'roles' => $roles,
            'menu' => 'users'
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'Username' => $request->Username,
            'role_id' => $request->role_id,
        ]);

        if ($request->password) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return redirect()->route('user.index');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('user.index');
    }
}
