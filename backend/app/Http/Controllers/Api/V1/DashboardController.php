<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Announcement\Models\Announcement;
use App\Domain\Event\Models\Event;
use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Resident\Models\Resident;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __invoke(): JsonResponse
    {
        return $this->success([
            'residents_count' => Resident::query()->where('is_active', true)->count(),
            'unpaid_invoices_count' => Invoice::query()->where('status', 'unpaid')->count(),
            'pending_letters_count' => LetterRequest::query()->whereIn('status', ['submitted', 'verified'])->count(),
            'cash_balance' => (int) CashAccount::query()->sum('balance'),
            'pinned_announcement' => Announcement::query()
                ->orderByDesc('is_pinned')
                ->latest('published_at')
                ->first(['id', 'title', 'body', 'published_at']),
            'next_event' => Event::query()
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->first(['id', 'title', 'location', 'starts_at']),
        ]);
    }
}
