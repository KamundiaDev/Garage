<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles = null)
    {
        $roles = explode(',', $roles ?? '');

        // If user not logged in → redirect to login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If logged in but role does not match → redirect to login
        if (!in_array(Auth::user()->role, $roles)) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
