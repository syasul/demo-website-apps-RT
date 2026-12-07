<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Tenant\Models\Plan;
use App\Domain\Tenant\Models\Tenant;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    use ApiResponse;

    public function plans(): JsonResponse
    {
        $plans = Plan::query()
            ->where('is_active', true)
            ->orderBy('price_monthly')
            ->get();

        return $this->success($plans);
    }

    public function currentSubscription(Request $request): JsonResponse
    {
        /** @var Tenant|null $tenant */
        $tenant = Tenant::query()->with('plan')->find($request->user()?->tenant_id);

        if ($tenant === null) {
            return $this->error('Tenant tidak ditemukan.', 404);
        }

        return $this->success([
            'tenant_status' => $tenant->status,
            'trial_ends_at' => $tenant->trial_ends_at?->toIso8601String(),
            'plan' => $tenant->plan,
        ]);
    }
}
