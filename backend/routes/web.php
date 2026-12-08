<?php

use App\Domain\Letter\Models\LetterRequest;
use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\ResolveTenantFromUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('admin.dashboard') : redirect()->route('admin.login'));

Route::get('/verify', function (Request $request) {
    $token = trim((string) $request->query('token', ''));
    $letter = null;

    if ($token !== '') {
        $letter = LetterRequest::query()
            ->withoutGlobalScope('tenant')
            ->with(['type', 'tenant', 'resident'])
            ->where('verify_token', $token)
            ->where('status', 'issued')
            ->first();
    }

    return view('verify', ['token' => $token, 'letter' => $letter]);
})->name('verify.page');

Route::prefix('admin')->group(function (): void {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    Route::middleware(['auth', EnsureAdminAccess::class, ResolveTenantFromUser::class])->group(function (): void {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('seed-demo', [AdminDashboardController::class, 'seedDemo'])->name('admin.seed-demo');
        Route::get('residents', [AdminDashboardController::class, 'residents'])->name('admin.residents');
        Route::post('residents', [AdminDashboardController::class, 'storeResident'])->name('admin.residents.store');
        Route::post('households', [AdminDashboardController::class, 'storeHousehold'])->name('admin.households.store');
        Route::post('residents/import', [AdminDashboardController::class, 'importResidentsCsv'])->name('admin.residents.import');
        Route::post('residents/mutations', [AdminDashboardController::class, 'storeMutation'])->name('admin.residents.mutations.store');
        Route::get('residents/export', [AdminDashboardController::class, 'exportResidentsCsv'])->name('admin.residents.export');
        Route::get('letters', [AdminDashboardController::class, 'letters'])->name('admin.letters');
        Route::post('letters', [AdminDashboardController::class, 'storeLetter'])->name('admin.letters.store');
        Route::post('letters/{letter}/approve', [AdminDashboardController::class, 'approveLetter'])->name('admin.letters.approve');
        Route::post('letters/{letter}/reject', [AdminDashboardController::class, 'rejectLetter'])->name('admin.letters.reject');
        Route::get('letters/{letter}/print', [AdminDashboardController::class, 'printLetter'])->name('admin.letters.print');
        Route::get('finance', [AdminDashboardController::class, 'finance'])->name('admin.finance');
        Route::post('finance/cash', [AdminDashboardController::class, 'storeCashTransaction'])->name('admin.cash.store');
        Route::post('finance/generate-invoices', [AdminDashboardController::class, 'generateInvoices'])->name('admin.invoices.generate');
        Route::get('finance/export', [AdminDashboardController::class, 'exportCashCsv'])->name('admin.finance.export');
        Route::post('invoices/{invoice}/pay', [AdminDashboardController::class, 'payInvoice'])->name('admin.invoices.pay');
        Route::get('announcements', [AdminDashboardController::class, 'announcements'])->name('admin.announcements');
        Route::post('announcements', [AdminDashboardController::class, 'storeAnnouncement'])->name('admin.announcements.store');
        Route::post('events', [AdminDashboardController::class, 'storeEvent'])->name('admin.events.store');
        Route::get('complaints', [AdminDashboardController::class, 'complaints'])->name('admin.complaints');
        Route::post('complaints/{complaint}/status', [AdminDashboardController::class, 'updateComplaintStatus'])->name('admin.complaints.status');
        Route::get('security', [AdminDashboardController::class, 'security'])->name('admin.security');
        Route::post('guests', [AdminDashboardController::class, 'storeGuest'])->name('admin.guests.store');
        Route::post('guests/{guest}/checkout', [AdminDashboardController::class, 'checkoutGuest'])->name('admin.guests.checkout');
        Route::post('patrols', [AdminDashboardController::class, 'storePatrol'])->name('admin.patrols.store');
        Route::post('patrols/{patrolSchedule}/status', [AdminDashboardController::class, 'updatePatrolStatus'])->name('admin.patrols.status');
        Route::get('reports', [AdminDashboardController::class, 'reports'])->name('admin.reports');
        Route::get('guide', [AdminDashboardController::class, 'guide'])->name('admin.guide');
    });
});
