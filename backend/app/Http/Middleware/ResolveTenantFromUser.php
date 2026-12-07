<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantFromUser
{
    /**
     * Resolve tenant_id strictly from the authenticated user's token/record,
     * never from client-supplied headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        TenantContext::clear();

        $user = $request->user();
        if ($user !== null && ! empty($user->tenant_id)) {
            TenantContext::set((string) $user->tenant_id);
        }

        try {
            return $next($request);
        } finally {
            TenantContext::clear();
        }
    }
}
