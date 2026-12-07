<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\SuperAdminSettingController;
use Illuminate\Support\Facades\Auth;

class GlobalAccessRestriction
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && $user->role < 2) {
            $routeName = $request->route() ? $request->route()->getName() : '';
            $role = $user->role; // 0 or 1
            if (str_contains($routeName, 'leads')) {
                if (!SuperAdminSettingController::getAccessSetting('leads', $role)) {
                    abort(403, 'Leads access is currently restricted by the SuperAdmin for your role.');
                }
            }
            if (str_contains($routeName, 'contacts')) {
                if (!SuperAdminSettingController::getAccessSetting('contacts', $role)) {
                    abort(403, 'Contacts access is currently restricted by the SuperAdmin for your role.');
                }
            }
        }
        return $next($request);
    }
}
