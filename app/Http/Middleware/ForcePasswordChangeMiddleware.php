<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChangeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'siswa' && $user->must_change_password) {
            // Check if current route is not change-password or logout
            if (!$request->routeIs('change-password') && !$request->routeIs('change-password.update') && !$request->routeIs('logout')) {
                return redirect()->route('change-password')->with('warning', 'Anda wajib mengubah password bawaan sebelum mengakses halaman lain.');
            }
        }

        return $next($request);
    }
}
