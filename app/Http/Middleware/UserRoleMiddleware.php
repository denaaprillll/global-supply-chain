<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserRoleMiddleware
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

        // Check if role is not admin (covers User, Manager, Analyst, Operator, Viewer, and unassigned)
        $roleName = $user->role ? strtolower($user->role->role_name) : '';
        if (!str_contains($roleName, 'admin')) {
            return $next($request);
        }

        // If admin, redirect to admin dashboard with an alert
        return redirect()->route('admin.dashboard')->with('error', 'Administrator diarahkan ke halaman Admin.');
    }
}
