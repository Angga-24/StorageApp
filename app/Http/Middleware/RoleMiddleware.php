<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
     public function handle(Request $request, Closure $next, $roles)
    {
        // 1. Harus login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Role yang diizinkan
        $allowedRoles = array_map(
            'trim',
            preg_split('/[,\|]/', $roles)
        );

        // 3. Role user (sesuai model Role kamu: roles.role)
        $userRole = $user->role->role ?? null;

        // 4. Kalau role tidak diizinkan
        if (!in_array($userRole, $allowedRoles)) {

            // redirect sesuai role
            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($userRole === 'user') {
                return redirect()->route('user.dashboard');
            }

            // fallback
            Auth::logout();
            return redirect()->route('login')
                ->withErrors('Akses ditolak');
        }

        return $next($request);
    }
}
