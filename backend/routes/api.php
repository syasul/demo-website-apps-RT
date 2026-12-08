<?php

use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BillingController;
use App\Http\Controllers\Api\V1\ComplaintController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\FinanceController;
use App\Http\Controllers\Api\V1\HouseholdController;
use App\Http\Controllers\Api\V1\LetterController;
use App\Http\Controllers\Api\V1\PaymentWebhookController;
use App\Http\Controllers\Api\V1\PrivacyController;
use App\Http\Controllers\Api\V1\ResidentController;
use App\Http\Controllers\Api\V1\RwReportController;
use App\Http\Controllers\Api\V1\SecurityController;
use App\Http\Controllers\Api\V1\VerifyLetterController;
use App\Http\Middleware\CheckPlanQuota;
use App\Http\Middleware\ResolveTenantFromUser;
use App\Http\Middleware\VerifyInternalHmac;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public document verification (rate-limited)
Route::get('verify/{token}', VerifyLetterController::class)->middleware('throttle:30,1');

// Deep health check
Route::get('health/deep', function () {
    $dbOk = true;
    try {
        DB::select('SELECT 1');
    } catch (Throwable) {
        $dbOk = false;
    }

    return response()->json([
        'status' => $dbOk ? 'ok' : 'degraded',
        'checks' => ['database' => $dbOk],
    ], $dbOk ? 200 : 503);
});

Route::prefix('v1')->group(function (): void {
    // Public auth & plans endpoints
    Route::get('billing/plans', [BillingController::class, 'plans']);
    Route::prefix('auth')->group(function (): void {
        Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    });

    // Internal webhook forwarded by Rust rt-engine (HMAC-SHA256 authenticated)
    Route::post('webhooks/payment', PaymentWebhookController::class)
        ->middleware(VerifyInternalHmac::class);

    // Authenticated + Tenant-isolated endpoints
    Route::middleware(['auth:sanctum', ResolveTenantFromUser::class, CheckPlanQuota::class])->group(function (): void {
        Route::get('billing/subscription', [BillingController::class, 'currentSubscription']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::get('dashboard', DashboardController::class);
        Route::get('me/export', [PrivacyController::class, 'exportMyData']);
        Route::delete('me', [PrivacyController::class, 'deleteMyAccount']);

        // Resident & Household
        Route::apiResource('households', HouseholdController::class)->only(['index', 'store', 'show']);
        Route::apiResource('residents', ResidentController::class)->only(['index', 'store', 'show']);

        // Letters
        Route::get('letter-types', [LetterController::class, 'types']);
        Route::apiResource('letters', LetterController::class)->only(['index', 'store', 'show']);
        Route::post('letters/{letter}/submit', [LetterController::class, 'submit']);
        Route::post('letters/{letter}/verify', [LetterController::class, 'verify']);
        Route::post('letters/{letter}/approve', [LetterController::class, 'approve']);
        Route::post('letters/{letter}/reject', [LetterController::class, 'reject']);
        Route::get('letters/{letter}/download', [LetterController::class, 'download']);

        // Finance
        Route::get('invoices', [FinanceController::class, 'invoices']);
        Route::post('invoices/{invoice}/pay', [FinanceController::class, 'payInvoice']);
        Route::get('cash-transactions', [FinanceController::class, 'cashTransactions']);
        Route::post('cash-transactions', [FinanceController::class, 'storeCashTransaction']);
        Route::get('reports/cash', [FinanceController::class, 'cashReport']);

        // Communications
        Route::apiResource('announcements', AnnouncementController::class)->only(['index', 'store']);
        Route::apiResource('events', EventController::class)->only(['index', 'store']);
        Route::post('events/{event}/rsvp', [EventController::class, 'rsvp']);
        Route::apiResource('complaints', ComplaintController::class)->only(['index', 'store']);
        Route::post('complaints/{complaint}/status', [ComplaintController::class, 'updateStatus']);
        Route::post('complaints/{complaint}/comments', [ComplaintController::class, 'addComment']);

        // Public Cash Summary (for Warga) & RW Aggregate
        Route::get('reports/cash-public', [FinanceController::class, 'publicCashSummary']);
        Route::get('rw/summary', [RwReportController::class, 'summary']);

        // Security: Guests & Patrol Schedules
        Route::get('guests', [SecurityController::class, 'guests']);
        Route::post('guests', [SecurityController::class, 'storeGuest']);
        Route::get('patrol-schedules', [SecurityController::class, 'patrolSchedules']);
        Route::post('patrol-schedules', [SecurityController::class, 'storePatrolSchedule']);
        Route::post('patrol-schedules/{patrolSchedule}/swap', [SecurityController::class, 'swapPatrol']);
    });
});
