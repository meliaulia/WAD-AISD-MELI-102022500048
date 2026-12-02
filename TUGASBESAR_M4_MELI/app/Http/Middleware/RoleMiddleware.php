<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah role user termasuk role yang diizinkan.
     * Tanda ...$roles membuat middleware ini bisa menerima banyak role,
     * contoh: role:admin atau role:admin,user
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login: arahkan ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Role tidak diizinkan: tolak dengan 403 Forbidden
        if (!in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}