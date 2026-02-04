<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    //
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('Username', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . Auth::user()->nama . '!');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }

    // (Opsional) Buat akun admin pertama kali
    public function seedAdmin()
    {
        if (!User::where('Username', 'admin')->exists()) {
            User::create([
                'name' => 'Admin',
                'Username' => 'admin',
                'password' => Hash::make('admin123'),
            ]);
        }

        return "Admin dibuat: admin / admin123";
    }
}
