<?php

namespace App\Http\Middleware;

use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanQuota
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user === null || empty($user->tenant_id)) {
            return $next($request);
        }

        /** @var Tenant|null $tenant */
        $tenant = Tenant::query()->with('plan')->find($user->tenant_id);
        if ($tenant === null) {
            return $next($request);
        }

        if (in_array($tenant->status, ['suspended', 'cancelled'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Langganan RT Anda sedang ditangguhkan. Silakan perpanjang paket.',
                'data' => null,
                'meta' => null,
                'errors' => null,
            ], 402);
        }

        if ($request->isMethod('POST') && $request->is('api/v1/residents')) {
            $maxResidents = $tenant->plan?->limits['max_residents'] ?? null;
            if (is_int($maxResidents)) {
                $currentCount = Resident::query()->count();
                if ($currentCount >= $maxResidents) {
                    return response()->json([
                        'success' => false,
                        'message' => "Kuota maksimal warga ({$maxResidents}) untuk paket Anda telah tercapai.",
                        'data' => null,
                        'meta' => null,
                        'errors' => null,
                    ], 402);
                }
            }
        }

        return $next($request);
    }
}
