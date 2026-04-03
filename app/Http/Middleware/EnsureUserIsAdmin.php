<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'You do not have access to this area.');
        }

        $user = Auth::user();
        
        // Check if user's role exists and is active
        $role = \App\Models\Role::where('name', $user->role)->where('is_active', true)->first();
        
        if (!$role) {
            return redirect()->route('admin.login')->with('error', 'You do not have access to this area.');
        }

        return $next($request);
    }
}
