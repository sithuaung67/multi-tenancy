<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (!$user || !$user->tenant_id) {
            return response()->json(['message'=>'Tenant not resolved'], 403);
        }
        // Inject current tenant_id into request for repository/service usage
        $request->attributes->set('tenant_id', $user->tenant_id);
        return $next($request);
    }
}
