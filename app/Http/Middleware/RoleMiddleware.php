<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:admin') atau middleware('role:pelanggan')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('alert', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Akses ditolak. Anda tidak memiliki hak untuk halaman ini.');
        }

        return $next($request);
    }
}
