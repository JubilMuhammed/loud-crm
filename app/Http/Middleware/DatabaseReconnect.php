<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DatabaseReconnect
{
    public function handle(Request $request, Closure $next)
    {
        try {
            DB::reconnect();
        } catch (\Exception $e) {
            // Log the error
        }
        
        return $next($request);
    }
}