<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SalesMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isSales()) {
            abort(403, 'Unauthorized - Sales access required');
        }
        
        return $next($request);
    }
}