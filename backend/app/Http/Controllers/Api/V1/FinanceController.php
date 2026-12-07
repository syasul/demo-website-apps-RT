<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Finance\Models\CashAccount;
use App\Domain\Finance\Models\CashTransaction;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Finance\Models\Payment;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    use ApiResponse;

    public function invoices(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('finance.view'), 403);

        $invoices = Invoice::query()
            ->with(['feeType:id,name', 'household:id,address'])
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($invoices);
    }

    public function payInvoice(Request $request, Invoice $invoice): JsonResponse
    {
        abort_unless($request->user()?->can('finance.write'), 403);

        if ($invoice->status === 'paid') {
            return $this->error('Tagihan sudah lunas.', 422);
        }

        $validated = $request->validate([
            'method' => ['required', 'in:cash,transfer,qris,va,ewallet'],
            'account_id' => ['nullable', 'uuid', 'exists:cash_accounts,id'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = DB::transaction(function () use ($request, $invoice, $validated): Payment {
            $payment = Payment::query()->create([
                'invoice_id' => $invoice->id,
                'method' => $validated['method'],
                'amount' => $invoice->amount,
                'status' => 'paid',
                'recorded_by' => $request->user()->id,
            ]);

            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            if (! empty($validated['account_id'])) {
                /** @var CashAccount $account */
                $account = CashAccount::query()->lockForUpdate()->findOrFail($validated['account_id']);
                $account->increment('balance', $invoice->amount);

                CashTransaction::query()->create([
                    'account_id' => $account->id,
                    'type' => 'income',
                    'category' => 'Iuran Warga',
                    'amount' => $invoice->amount,
                    'transaction_date' => now('Asia/Jakarta')->toDateString(),
                    'description' => $validated['note'] ?? "Pembayaran tagihan periode {$invoice->period}",
                    'created_by' => $request->user()->id,
                ]);
            }

            return $payment;
        });

        return $this->success($payment, 'Pembayaran berhasil dicatat.', 201);
    }

    public function cashTransactions(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('finance.view'), 403);

        $transactions = CashTransaction::query()
            ->latest('transaction_date')
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return $this->paginated($transactions);
    }

    public function storeCashTransaction(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('finance.write'), 403);

        $validated = $request->validate([
            'account_id' => ['required', 'uuid', 'exists:cash_accounts,id'],
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $tx = DB::transaction(function () use ($request, $validated): CashTransaction {
            /** @var CashAccount $account */
            $account = CashAccount::query()->lockForUpdate()->findOrFail($validated['account_id']);

            if ($validated['type'] === 'income') {
                $account->increment('balance', $validated['amount']);
            } else {
                $account->decrement('balance', $validated['amount']);
            }

            return CashTransaction::query()->create([
                'account_id' => $account->id,
                'type' => $validated['type'],
                'category' => $validated['category'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'description' => $validated['description'],
                'created_by' => $request->user()->id,
            ]);
        });

        return $this->success($tx, 'Transaksi kas berhasil dicatat.', 201);
    }

    public function cashReport(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('finance.report') || $request->user()?->can('finance.view'), 403);

        $income = (int) CashTransaction::query()->where('type', 'income')->sum('amount');
        $expense = (int) CashTransaction::query()->where('type', 'expense')->sum('amount');
        $totalBalance = (int) CashAccount::query()->sum('balance');

        return $this->success([
            'total_income' => $income,
            'total_expense' => $expense,
            'net_cashflow' => $income - $expense,
            'total_balance' => $totalBalance,
        ]);
    }

    /**
     * Transparansi kas publik untuk warga (ringkasan agregat tanpa data pribadi).
     */
    public function publicCashSummary(Request $request): JsonResponse
    {
        abort_unless($request->user()?->can('finance.view'), 403);

        $income = (int) CashTransaction::query()->where('type', 'income')->sum('amount');
        $expense = (int) CashTransaction::query()->where('type', 'expense')->sum('amount');
        $totalBalance = (int) CashAccount::query()->sum('balance');

        return $this->success([
            'total_income' => $income,
            'total_expense' => $expense,
            'total_balance' => $totalBalance,
        ]);
    }
}
