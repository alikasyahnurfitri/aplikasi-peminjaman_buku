<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login atau bukan admin, lempar ke dashboard user
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/user/dashboard')->with('error', 'Akses khusus Admin!');
        }

        return $next($request);
    }
}