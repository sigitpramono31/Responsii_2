<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        if (Auth::check()) {
            // 2. Jika login tapi BUKAN admin, dan mencoba mengakses halaman berawalan /admin
            if (Auth::user()->role !== 'admin' && $request->is('admin*')) {
                // Alihkan ke halaman toko dengan pesan peringatan (opsional)
                return redirect('/')->with('status', 'Anda tidak memiliki akses ke halaman admin.');
            }
        }

        return $next($request);
    }
}