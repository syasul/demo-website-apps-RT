<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Finance\Models\Invoice;
use App\Domain\Finance\Models\Payment;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'gateway_ref' => ['required', 'string', 'max:120'],
            'invoice_id' => ['required', 'uuid'],
            'method' => ['required', 'in:qris,va,ewallet,transfer'],
            'amount' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:paid,failed,expired'],
            'raw_payload' => ['nullable', 'array'],
        ]);

        // Idempotency: if gateway_ref already recorded with same status, return 200 OK
        $existing = Payment::query()
            ->withoutGlobalScope('tenant')
            ->where('gateway_ref', $validated['gateway_ref'])
            ->first();

        if ($existing !== null) {
            return $this->success($existing, 'Webhook sudah diproses sebelumnya (idempotent).');
        }

        /** @var Invoice|null $invoice */
        $invoice = Invoice::query()
            ->withoutGlobalScope('tenant')
            ->find($validated['invoice_id']);

        if ($invoice === null) {
            return $this->error('Tagihan tidak ditemukan.', 404);
        }

        $payment = DB::transaction(function () use ($invoice, $validated): Payment {
            $payment = Payment::query()->create([
                'tenant_id' => $invoice->tenant_id,
                'invoice_id' => $invoice->id,
                'method' => $validated['method'],
                'gateway_ref' => $validated['gateway_ref'],
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'raw_payload' => $validated['raw_payload'] ?? null,
            ]);

            if ($validated['status'] === 'paid' && $invoice->status !== 'paid') {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            return $payment;
        });

        return $this->success($payment, 'Webhook pembayaran diproses.', 201);
    }
}
