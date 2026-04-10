<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mengecek apakah user sudah login DAN usertype-nya adalah 'admin'
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tendang balik ke dashboard user biasa
        return redirect('/dashboard')->with('error', 'Akses ditolak.');
    }
}
