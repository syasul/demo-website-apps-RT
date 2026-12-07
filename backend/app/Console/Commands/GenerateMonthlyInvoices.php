<?php

namespace App\Console\Commands;

use App\Domain\Finance\Models\FeeType;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Resident\Models\Household;
use Illuminate\Console\Command;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'rtpro:generate-invoices {--period= : Periode YYYY-MM (default bulan ini WIB)}';

    protected $description = 'Generate tagihan iuran bulanan secara idempotent untuk seluruh KK aktif';

    public function handle(): int
    {
        $period = (string) ($this->option('period') ?: now('Asia/Jakarta')->format('Y-m'));
        $dueDate = now('Asia/Jakarta')->endOfMonth()->toDateString();
        $created = 0;

        $feeTypes = FeeType::query()
            ->withoutGlobalScope('tenant')
            ->where('is_active', true)
            ->where('period', 'monthly')
            ->get();

        foreach ($feeTypes as $fee) {
            $households = Household::query()
                ->withoutGlobalScope('tenant')
                ->where('tenant_id', $fee->tenant_id)
                ->where('status', 'active')
                ->get();

            foreach ($households as $household) {
                $invoice = Invoice::query()->withoutGlobalScope('tenant')->firstOrCreate(
                    [
                        'tenant_id' => $fee->tenant_id,
                        'household_id' => $household->id,
                        'fee_type_id' => $fee->id,
                        'period' => $period,
                    ],
                    [
                        'amount' => $fee->amount,
                        'due_date' => $dueDate,
                        'status' => 'unpaid',
                    ],
                );

                if ($invoice->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        $this->info("Selesai: {$created} tagihan baru dibuat untuk periode {$period}.");

        return self::SUCCESS;
    }
}
