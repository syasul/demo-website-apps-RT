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
use App\Domain\Letter\Models\LetterType;
use App\Domain\Patrol\Models\PatrolSchedule;
use App\Domain\Resident\Models\Household;
use App\Domain\Resident\Models\Resident;
use App\Domain\Resident\Models\ResidentMutation;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $period = now('Asia/Jakarta')->format('Y-m');
        $monthPaidAmount = (int) Invoice::query()->where('period', $period)->where('status', 'paid')->sum('amount');
        $monthTotalAmount = (int) Invoice::query()->where('period', $period)->sum('amount');
        $collectionRate = $monthTotalAmount > 0 ? (int) round(($monthPaidAmount / $monthTotalAmount) * 100) : 0;

        return view('admin.dashboard', [
            'stats' => [
                'residents' => Resident::query()->where('is_active', true)->count(),
                'male' => Resident::query()->where('is_active', true)->where('gender', 'L')->count(),
                'female' => Resident::query()->where('is_active', true)->where('gender', 'P')->count(),
                'pending_letters' => LetterRequest::query()->whereIn('status', ['submitted', 'verified'])->count(),
                'unpaid_invoices' => Invoice::query()->where('status', 'unpaid')->count(),
                'paid_invoices' => Invoice::query()->where('status', 'paid')->count(),
                'open_complaints' => Complaint::query()->whereIn('status', ['open', 'in_progress'])->count(),
                'cash_balance' => $balance,
                'income' => $income,
                'expense' => $expense,
                'month_paid' => $monthPaidAmount,
                'month_total' => $monthTotalAmount,
                'collection_rate' => $collectionRate,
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

    public function seedDemo(): RedirectResponse
    {
        Artisan::call('db:seed', ['--force' => true]);

        return back()->with('success', 'Data demo RT Pro berhasil dimuat!');
    }

    public function security(): View
    {
        $guests = Guest::query()->latest('arrived_at')->limit(50)->get();
        $patrols = PatrolSchedule::query()->with('assignedUser')->orderByDesc('patrol_date')->limit(50)->get();
        $users = User::query()
            ->where('tenant_id', auth()->user()?->tenant_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.security', [
            'stats' => [
                'active_guests' => Guest::query()->whereNull('left_at')->count(),
                'total_guests' => Guest::query()->count(),
                'scheduled_patrols' => PatrolSchedule::query()->where('status', 'scheduled')->count(),
                'completed_patrols' => PatrolSchedule::query()->where('status', 'completed')->count(),
            ],
            'guests' => $guests,
            'patrols' => $patrols,
            'users' => $users,
        ]);
    }

    public function storeGuest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'purpose' => ['required', 'string', 'max:255'],
            'host_address' => ['required', 'string', 'max:255'],
            'expected_leave_at' => ['nullable', 'date'],
        ]);

        Guest::query()->create([
            'reported_by' => $request->user()?->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'purpose' => $validated['purpose'],
            'host_address' => $validated['host_address'],
            'arrived_at' => now(),
            'expected_leave_at' => $validated['expected_leave_at'] ?? null,
            'qr_token' => hash('sha256', (string) Str::uuid7()),
        ]);

        return back()->with('success', 'Tamu wajib lapor berhasil dicatat.');
    }

    public function checkoutGuest(Guest $guest): RedirectResponse
    {
        $guest->update(['left_at' => now()]);

        return back()->with('success', "Tamu {$guest->name} ditandai sudah keluar.");
    }

    public function storePatrol(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patrol_date' => ['required', 'date'],
            'shift' => ['required', 'string', 'max:40'],
            'assigned_user_id' => ['required', 'uuid', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        PatrolSchedule::query()->create([
            'patrol_date' => $validated['patrol_date'],
            'shift' => $validated['shift'],
            'assigned_user_id' => $validated['assigned_user_id'],
            'status' => 'scheduled',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Jadwal ronda baru berhasil ditambahkan.');
    }

    public function updatePatrolStatus(Request $request, PatrolSchedule $patrolSchedule): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:scheduled,completed,swapped,absent'],
        ]);

        $patrolSchedule->update(['status' => $validated['status']]);

        return back()->with('success', 'Status jadwal ronda diperbarui.');
    }

    public function residents(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $residents = Resident::query()
            ->with('household')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($statusFilter !== '', fn ($q) => $q->where('residence_status', $statusFilter))
            ->latest()
            ->limit(100)
            ->get();

        return view('admin.residents', [
            'search' => $search,
            'statusFilter' => $statusFilter,
            'households' => Household::query()->withCount('residents')->orderBy('address')->get(),
            'mutations' => ResidentMutation::query()->with('resident')->latest('mutation_date')->limit(20)->get(),
            'demoStats' => [
                'total' => Resident::query()->where('is_active', true)->count(),
                'male' => Resident::query()->where('is_active', true)->where('gender', 'L')->count(),
                'female' => Resident::query()->where('is_active', true)->where('gender', 'P')->count(),
                'households' => Household::query()->where('status', 'active')->count(),
            ],
            'residents' => $residents,
        ]);
    }

    public function storeMutation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'resident_id' => ['required', 'uuid', 'exists:residents,id'],
            'type' => ['required', 'in:datang,pindah,lahir,meninggal'],
            'mutation_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            ResidentMutation::query()->create([
                'resident_id' => $validated['resident_id'],
                'type' => $validated['type'],
                'mutation_date' => $validated['mutation_date'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $request->user()?->id,
            ]);

            if (in_array($validated['type'], ['pindah', 'meninggal'], true)) {
                Resident::query()->where('id', $validated['resident_id'])->update(['is_active' => false]);
            }
        });

        return back()->with('success', 'Mutasi warga berhasil dicatat.');
    }

    public function storeResident(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'residence_status' => ['required', 'in:tetap,kontrak,kos'],
            'household_id' => ['nullable', 'uuid', 'exists:households,id'],
        ]);

        $nikHash = Resident::hashNik($validated['nik']);
        if (Resident::query()->where('nik_hash', $nikHash)->exists()) {
            return back()->withErrors(['nik' => 'NIK sudah terdaftar di RT ini.']);
        }

        Resident::query()->create([
            'household_id' => $validated['household_id'] ?? null,
            'nik_enc' => $validated['nik'],
            'nik_hash' => $nikHash,
            'name' => $validated['name'],
            'gender' => $validated['gender'],
            'occupation' => $validated['occupation'] ?? null,
            'residence_status' => $validated['residence_status'],
        ]);

        return back()->with('success', 'Data warga berhasil disimpan.');
    }

    public function storeHousehold(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kk_number' => ['required', 'digits:16'],
            'address' => ['required', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
        ]);

        $kkHash = Household::hashKk($validated['kk_number']);
        if (Household::query()->where('kk_hash', $kkHash)->exists()) {
            return back()->withErrors(['kk_number' => 'Nomor KK sudah terdaftar di RT ini.']);
        }

        Household::query()->create([
            'kk_number_enc' => $validated['kk_number'],
            'kk_hash' => $kkHash,
            'address' => $validated['address'],
            'rt' => $validated['rt'] ?? null,
            'rw' => $validated['rw'] ?? null,
            'status' => 'active',
        ]);

        return back()->with('success', 'Kartu Keluarga (KK) baru berhasil ditambahkan.');
    }

    public function importResidentsCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = $path !== false ? fopen($path, 'r') : false;
        if ($handle === false) {
            return back()->withErrors(['csv_file' => 'Gagal membaca file CSV.']);
        }

        $imported = 0;
        $headerSkipped = false;

        DB::transaction(function () use ($handle, &$imported, &$headerSkipped): void {
            while (($row = fgetcsv($handle)) !== false) {
                if (! $headerSkipped) {
                    $headerSkipped = true;
                    if (isset($row[0]) && str_contains(strtolower((string) $row[0]), 'nik')) {
                        continue;
                    }
                }

                $nik = preg_replace('/[^0-9]/', '', (string) ($row[0] ?? ''));
                $name = trim((string) ($row[1] ?? ''));
                $gender = strtoupper(trim((string) ($row[2] ?? 'L')));

                if (strlen($nik) !== 16 || $name === '' || ! in_array($gender, ['L', 'P'], true)) {
                    continue;
                }

                $nikHash = Resident::hashNik($nik);
                if (Resident::query()->where('nik_hash', $nikHash)->exists()) {
                    continue;
                }

                Resident::query()->create([
                    'nik_enc' => $nik,
                    'nik_hash' => $nikHash,
                    'name' => $name,
                    'gender' => $gender,
                    'occupation' => trim((string) ($row[3] ?? '')) ?: null,
                    'residence_status' => in_array($row[4] ?? '', ['tetap', 'kontrak', 'kos'], true) ? $row[4] : 'tetap',
                ]);
                $imported++;
            }
        });

        fclose($handle);

        return back()->with('success', "Import selesai: {$imported} warga baru berhasil ditambahkan.");
    }

    public function exportResidentsCsv(): StreamedResponse
    {
        $residents = Resident::query()->with('household')->orderBy('name')->get();

        return response()->streamDownload(function () use ($residents): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nama', 'NIK (Masked)', 'JK', 'Pekerjaan', 'Status Tinggal', 'Alamat']);
            foreach ($residents as $r) {
                fputcsv($out, [
                    $r->name,
                    $r->maskedNik(),
                    $r->gender,
                    $r->occupation ?? '-',
                    $r->residence_status,
                    $r->household->address ?? '-',
                ]);
            }
            fclose($out);
        }, 'data-warga-'.now('Asia/Jakarta')->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function letters(): View
    {
        return view('admin.letters', [
            'letters' => LetterRequest::query()->with(['type', 'resident'])->latest()->limit(50)->get(),
            'letterTypes' => LetterType::query()->where('is_active', true)->orderBy('name')->get(),
            'residents' => Resident::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeLetter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type_id' => ['required', 'uuid', 'exists:letter_types,id'],
            'resident_id' => ['required', 'uuid', 'exists:residents,id'],
            'keperluan' => ['required', 'string', 'max:255'],
        ]);

        LetterRequest::query()->create([
            'type_id' => $validated['type_id'],
            'resident_id' => $validated['resident_id'],
            'requested_by' => $request->user()?->id,
            'data' => ['keperluan' => $validated['keperluan']],
            'status' => 'submitted',
        ]);

        return back()->with('success', 'Pengajuan surat baru berhasil dibuat.');
    }

    public function rejectLetter(Request $request, LetterRequest $letter): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:300'],
        ]);

        $letter->update([
            'status' => 'rejected',
            'rejected_reason' => $validated['reason'],
        ]);

        return back()->with('success', 'Pengajuan surat ditolak.');
    }

    public function printLetter(LetterRequest $letter): View
    {
        $letter->load(['type', 'resident.household', 'tenant']);

        return view('admin.letter-print', ['letter' => $letter]);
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
            'accounts' => CashAccount::query()->orderBy('name')->get(),
            'unpaidInvoices' => Invoice::query()
                ->with(['feeType', 'household.residents'])
                ->where('status', 'unpaid')
                ->latest()
                ->get(),
            'invoices' => Invoice::query()->with(['feeType', 'household'])->latest()->limit(50)->get(),
            'transactions' => CashTransaction::query()->latest('transaction_date')->latest()->limit(30)->get(),
        ]);
    }

    public function reports(): View
    {
        $incomeByCategory = CashTransaction::query()
            ->selectRaw('category, SUM(amount) as total')
            ->where('type', 'income')
            ->groupBy('category')
            ->get();

        $expenseByCategory = CashTransaction::query()
            ->selectRaw('category, SUM(amount) as total')
            ->where('type', 'expense')
            ->groupBy('category')
            ->get();

        return view('admin.reports', [
            'incomeByCategory' => $incomeByCategory,
            'expenseByCategory' => $expenseByCategory,
            'totals' => [
                'income' => (int) CashTransaction::query()->where('type', 'income')->sum('amount'),
                'expense' => (int) CashTransaction::query()->where('type', 'expense')->sum('amount'),
                'balance' => (int) CashAccount::query()->sum('balance'),
                'residents' => Resident::query()->where('is_active', true)->count(),
                'households' => Household::query()->where('status', 'active')->count(),
                'letters_issued' => LetterRequest::query()->where('status', 'issued')->count(),
            ],
        ]);
    }

    public function guide(): View
    {
        return view('admin.guide');
    }

    public function storeCashTransaction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'uuid', 'exists:cash_accounts,id'],
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            /** @var CashAccount $account */
            $account = CashAccount::query()->lockForUpdate()->findOrFail($validated['account_id']);
            if ($validated['type'] === 'income') {
                $account->increment('balance', $validated['amount']);
            } else {
                $account->decrement('balance', $validated['amount']);
            }

            CashTransaction::query()->create([
                'account_id' => $account->id,
                'type' => $validated['type'],
                'category' => $validated['category'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'description' => $validated['description'],
                'created_by' => $request->user()?->id,
            ]);
        });

        return back()->with('success', 'Transaksi kas berhasil dicatat (immutable).');
    }

    public function generateInvoices(): RedirectResponse
    {
        Artisan::call('rtpro:generate-invoices');

        return back()->with('success', trim(Artisan::output()) ?: 'Generator tagihan bulanan selesai dijalankan.');
    }

    public function exportCashCsv(): StreamedResponse
    {
        $txs = CashTransaction::query()->latest('transaction_date')->get();

        return response()->streamDownload(function () use ($txs): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Tipe', 'Kategori', 'Nominal', 'Keterangan']);
            foreach ($txs as $t) {
                fputcsv($out, [
                    $t->transaction_date->toDateString(),
                    $t->type,
                    $t->category,
                    $t->amount,
                    $t->description,
                ]);
            }
            fclose($out);
        }, 'buku-kas-rt-'.now('Asia/Jakarta')->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
            'events' => Event::query()->orderBy('starts_at')->limit(20)->get(),
        ]);
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Event::query()->create([
            'title' => $validated['title'],
            'location' => $validated['location'] ?? 'Balai RT',
            'starts_at' => $validated['starts_at'],
            'description' => $validated['description'] ?? null,
            'created_by' => $request->user()?->id,
        ]);

        return back()->with('success', 'Agenda kegiatan RT berhasil ditambahkan.');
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
