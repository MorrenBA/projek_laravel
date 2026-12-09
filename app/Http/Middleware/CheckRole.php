<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // jika user belum login atau rolenya tidak sesuai 
        if (!auth()->check() || auth()->user()->role !== $role) {
            abort(403, 'unauthorized action. Anda Tidak memiliki hak akses ke halaman ini.');
        }
        return $next($request);
    }
}
