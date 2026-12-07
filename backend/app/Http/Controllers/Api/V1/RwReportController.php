<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Finance\Models\CashAccount;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Resident\Models\Resident;
use App\Domain\Tenant\Models\Tenant;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RwReportController extends Controller
{
    use ApiResponse;

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->hasAnyRole(['ketua_rw', 'super_admin']), 403);

        /** @var Tenant|null $rw */
        $rw = Tenant::query()->find($user->tenant_id);
        if ($rw === null || $rw->type !== 'rw') {
            return $this->error('Akun ini tidak terhubung dengan tenant RW.', 422);
        }

        $childRts = Tenant::query()
            ->where('parent_tenant_id', $rw->id)
            ->get(['id', 'code', 'name']);

        $rtIds = $childRts->pluck('id')->all();

        $residentsCount = Resident::query()
            ->withoutGlobalScope('tenant')
            ->whereIn('tenant_id', $rtIds)
            ->where('is_active', true)
            ->count();

        $lettersPending = LetterRequest::query()
            ->withoutGlobalScope('tenant')
            ->whereIn('tenant_id', $rtIds)
            ->whereIn('status', ['submitted', 'verified'])
            ->count();

        $totalCash = (int) CashAccount::query()
            ->withoutGlobalScope('tenant')
            ->whereIn('tenant_id', $rtIds)
            ->sum('balance');

        return $this->success([
            'rw' => ['id' => $rw->id, 'code' => $rw->code, 'name' => $rw->name],
            'rt_count' => $childRts->count(),
            'rts' => $childRts,
            'total_residents' => $residentsCount,
            'letters_pending' => $lettersPending,
            'total_cash_balance' => $totalCash,
        ]);
    }
}
