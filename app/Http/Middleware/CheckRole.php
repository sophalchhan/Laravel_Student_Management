<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Get user role
        $userRole = Auth::user()->role ?? 'user';
        
        // Check if user role is allowed
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // If not authorized, abort with 403
        abort(403, 'Unauthorized access. You do not have permission to perform this action.');
    }
}