<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Letter\Models\LetterRequest;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class VerifyLetterController extends Controller
{
    use ApiResponse;

    public function __invoke(string $token): JsonResponse
    {
        $letter = LetterRequest::query()
            ->withoutGlobalScope('tenant')
            ->with(['type:id,name,code', 'tenant:id,name,code', 'resident:id,name'])
            ->where('verify_token', $token)
            ->where('status', 'issued')
            ->first();

        if ($letter === null) {
            return $this->error('Dokumen tidak ditemukan atau tidak valid.', 404);
        }

        return $this->success([
            'valid' => true,
            'number' => $letter->number,
            'type' => $letter->type?->name,
            'resident_name' => $letter->resident?->name,
            'tenant_name' => $letter->tenant?->name,
            'issued_at' => $letter->issued_at?->toIso8601String(),
            'pdf_sha256' => $letter->pdf_sha256,
        ], 'Dokumen sah dan terverifikasi.');
    }
}
