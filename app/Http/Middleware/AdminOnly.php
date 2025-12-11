<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // cek: apakah sudah login sebagai admin?
        // di AuthController, setelah login sukses, kita set session 'is_admin' = true
        if (! $request->session()->get('is_admin')) {
            // kalau belum admin, balikin ke halaman login
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login dulu sebagai admin.');
        }

        // kalau sudah admin, lanjut ke halaman yang diminta
        return $next($request);
    }
}
