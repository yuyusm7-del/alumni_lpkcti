<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Optional, tapi baik untuk kejelasan

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect('/login');
        }

        // 2. Periksa apakah peran pengguna adalah 'admin'
        // Diasumsikan kolom 'role' ada di tabel users
        if (Auth::user()->role === 'admin') {
            // Jika admin, lanjutkan permintaan
            return $next($request);
        }

        // 3. Jika bukan admin, tolak akses
        // Menggunakan abort 403 (Forbidden)
        abort(403, 'Akses Ditolak: Anda tidak memiliki izin Admin.');
    }
}
