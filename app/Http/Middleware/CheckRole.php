<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if (Auth::user()->role !== $role) {
            // Jika tidak sesuai, lempar ke halaman beranda atau beri error 403 (Unauthorized)
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }
        return $next($request);
    }
}
