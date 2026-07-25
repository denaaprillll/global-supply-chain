<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if role contains 'admin' (covers 'Admin' and 'Super Admin')
        $roleName = $user->role ? strtolower($user->role->role_name) : '';
        if (str_contains($roleName, 'admin')) {
            return $next($request);
        }

        // If not admin, redirect to user dashboard with an alert
        return redirect()->route('user.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman Administrator.');
    }
}
