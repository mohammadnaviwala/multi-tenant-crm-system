<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ManagerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isManager()) {
            abort(403, 'Unauthorized - Manager access required');
        }
        
        return $next($request);
    }
}