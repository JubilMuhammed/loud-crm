<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // In app/Http/Middleware/RedirectIfAuthenticated.php

public function handle(Request $request, Closure $next, ...$guards)
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
    $role = Auth::user()->role; 
    
    if ($role == 2) {
        return redirect(route('superadmin.dashboard'));
    } 
    if ($role == 1) {
        return redirect(route('admin.dashboard'));
    }
    // ⭐ This is the critical redirection point that must point to 'user.dashboard'
    if ($role == 3) {
        return redirect(route('user.dashboard')); 
    } 
     if ($role == 4) {
                return redirect(route('hr.dashboard'));
            }
    
    return redirect(route('user.dashboard'));
}
    }

    return $next($request);
}
}
