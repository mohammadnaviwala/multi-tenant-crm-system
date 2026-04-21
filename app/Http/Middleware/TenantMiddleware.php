<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $subdomain = $request->route('subdomain') ?? $request->getHost();
        
        $tenant = Tenant::where('subdomain', $subdomain)
                        ->where('is_active', true)
                        ->first();
        
        if (!$tenant || !$tenant->isSubscriptionValid()) {
            abort(403, 'Tenant not found or subscription expired');
        }
        
        session(['tenant_id' => $tenant->id]);
        $request->merge(['tenant' => $tenant]);
        app()->instance('tenant', $tenant);
        
        return $next($request);
    }
}