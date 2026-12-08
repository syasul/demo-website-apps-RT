<?php

namespace App\Http\Controllers\Web;

use App\Domain\Announcement\Models\Announcement;
use App\Domain\Complaint\Models\Complaint;
use App\Domain\Event\Models\Event;
use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\CashTransaction;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Finance\Models\Payment;
use App\Domain\Guest\Models\Guest;
use App\Domain\Letter\Actions\GenerateLetterNumber;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Patrol\Models\PatrolSchedule;
use App\Domain\Resident\Models\Resident;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $income = (int) CashTransaction::query()->where('type', 'income')->sum('amount');
        $expense = (int) CashTransaction::query()->where('type', 'expense')->sum('amount');
        $balance = (int) CashAccount::query()->sum('balance');

        $months = [];
        $incomeSeries = [];
        $expenseSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $dt = now('Asia/Jakarta')->subMonths($i);
            $start = $dt->copy()->startOfMonth()->toDateString();
            $end = $dt->copy()->endOfMonth()->toDateString();
            $months[] = $dt->translatedFormat('M Y');
            $incomeSeries[] = (int) CashTransaction::query()
                ->where('type', 'income')
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');
            $expenseSeries[] = (int) CashTransaction::query()
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');
        }

        return view('admin.dashboard', [
            'stats' => [
                'residents' => Resident::query()->where('is_active', true)->count(),
                'pending_letters' => LetterRequest::query()->whereIn('status', ['submitted', 'verified'])->count(),
                'unpaid_invoices' => Invoice::query()->where('status', 'unpaid')->count(),
                'paid_invoices' => Invoice::query()->where('status', 'paid')->count(),
                'open_complaints' => Complaint::query()->whereIn('status', ['open', 'in_progress'])->count(),
                'cash_balance' => $balance,
                'income' => $income,
                'expense' => $expense,
            ],
            'chart' => [
                'months' => $months,
                'income' => $incomeSeries,
                'expense' => $expenseSeries,
            ],
            'upcomingEvents' => Event::query()->where('starts_at', '>=', now())->orderBy('starts_at')->limit(4)->get(),
            'recentLetters' => LetterRequest::query()->with(['type', 'resident'])->latest()->limit(5)->get(),
            'recentComplaints' => Complaint::query()->latest()->limit(5)->get(),
        ]);
    }

    public function security(): View
    {
        return view('admin.security', [
            'guests' => Guest::query()->latest('arrived_at')->limit(30)->get(),
            'patrols' => PatrolSchedule::query()->orderByDesc('patrol_date')->limit(30)->get(),
        ]);
    }

    public function residents(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        return view('admin.residents', [
            'search' => $search,
            'residents' => Resident::query()
                ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                ->latest()
                ->limit(50)
                ->get(),
        ]);
    }

    public function storeResident(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
        ]);

        $nikHash = Resident::hashNik($validated['nik']);
        if (Resident::query()->where('nik_hash', $nikHash)->exists()) {
            return back()->withErrors(['nik' => 'NIK sudah terdaftar di RT ini.']);
        }

        Resident::query()->create([
            'nik_enc' => $validated['nik'],
            'nik_hash' => $nikHash,
            'name' => $validated['name'],
            'gender' => $validated['gender'],
            'residence_status' => 'tetap',
        ]);

        return back()->with('success', 'Data warga berhasil disimpan.');
    }

    public function letters(): View
    {
        return view('admin.letters', [
            'letters' => LetterRequest::query()->with(['type', 'resident'])->latest()->limit(50)->get(),
        ]);
    }

    public function approveLetter(Request $request, LetterRequest $letter, GenerateLetterNumber $numberGenerator): RedirectResponse
    {
        $letter->load(['type', 'tenant']);

        $number = $numberGenerator->execute(
            (string) $letter->tenant_id,
            (string) ($letter->tenant->code ?? 'RT'),
            (string) ($letter->type->code ?? 'UMUM'),
        );

        $letter->update([
            'number' => $number,
            'status' => 'issued',
            'verify_token' => hash('sha256', (string) Str::uuid7().$letter->id),
            'signed_by' => $request->user()?->id,
            'issued_at' => now(),
        ]);

        return back()->with('success', "Surat diterbitkan dengan nomor {$number}.");
    }

    public function finance(): View
    {
        return view('admin.finance', [
            'summary' => [
                'income' => (int) CashTransaction::query()->where('type', 'income')->sum('amount'),
                'expense' => (int) CashTransaction::query()->where('type', 'expense')->sum('amount'),
                'balance' => (int) CashAccount::query()->sum('balance'),
            ],
            'invoices' => Invoice::query()->with('feeType')->latest()->limit(50)->get(),
        ]);
    }

    public function payInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return back();
        }

        DB::transaction(function () use ($request, $invoice): void {
            Payment::query()->create([
                'invoice_id' => $invoice->id,
                'method' => 'cash',
                'amount' => $invoice->amount,
                'status' => 'paid',
                'recorded_by' => $request->user()?->id,
            ]);

            $invoice->update(['status' => 'paid', 'paid_at' => now()]);

            $account = CashAccount::query()->first();
            if ($account !== null) {
                $account->increment('balance', $invoice->amount);
                CashTransaction::query()->create([
                    'account_id' => $account->id,
                    'type' => 'income',
                    'category' => 'Iuran Warga',
                    'amount' => $invoice->amount,
                    'transaction_date' => now('Asia/Jakarta')->toDateString(),
                    'description' => "Pembayaran tunai periode {$invoice->period}",
                    'created_by' => $request->user()?->id,
                ]);
            }
        });

        return back()->with('success', 'Pembayaran tunai berhasil dicatat.');
    }

    public function announcements(): View
    {
        return view('admin.announcements', [
            'announcements' => Announcement::query()->latest('published_at')->limit(30)->get(),
        ]);
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        Announcement::query()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'published_at' => now(),
            'created_by' => $request->user()?->id,
        ]);

        return back()->with('success', 'Pengumuman dipublikasikan.');
    }

    public function complaints(): View
    {
        return view('admin.complaints', [
            'complaints' => Complaint::query()->latest()->limit(50)->get(),
        ]);
    }

    public function updateComplaintStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,rejected'],
        ]);

        $complaint->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pengaduan diperbarui.');
    }
}
