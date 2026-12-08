<?php

use App\Domain\Letter\Models\LetterRequest;
use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\ResolveTenantFromUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'));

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
        Route::get('residents', [AdminDashboardController::class, 'residents'])->name('admin.residents');
        Route::post('residents', [AdminDashboardController::class, 'storeResident'])->name('admin.residents.store');
        Route::get('letters', [AdminDashboardController::class, 'letters'])->name('admin.letters');
        Route::post('letters/{letter}/approve', [AdminDashboardController::class, 'approveLetter'])->name('admin.letters.approve');
        Route::get('finance', [AdminDashboardController::class, 'finance'])->name('admin.finance');
        Route::post('invoices/{invoice}/pay', [AdminDashboardController::class, 'payInvoice'])->name('admin.invoices.pay');
        Route::get('announcements', [AdminDashboardController::class, 'announcements'])->name('admin.announcements');
        Route::post('announcements', [AdminDashboardController::class, 'storeAnnouncement'])->name('admin.announcements.store');
        Route::get('complaints', [AdminDashboardController::class, 'complaints'])->name('admin.complaints');
        Route::post('complaints/{complaint}/status', [AdminDashboardController::class, 'updateComplaintStatus'])->name('admin.complaints.status');
        Route::get('security', [AdminDashboardController::class, 'security'])->name('admin.security');
    });
});
