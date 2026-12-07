<?php

namespace App\Domain\Letter\Actions;

use App\Domain\Letter\Models\LetterRequest;
use Illuminate\Support\Facades\DB;

final class GenerateLetterNumber
{
    private const ROMAN_MONTHS = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    public function execute(string $tenantId, string $tenantCode, string $letterTypeCode): string
    {
        return DB::transaction(function () use ($tenantId, $tenantCode, $letterTypeCode): string {
            $year = (int) now('Asia/Jakarta')->format('Y');
            $month = (int) now('Asia/Jakarta')->format('n');
            $romanMonth = self::ROMAN_MONTHS[$month];

            $count = LetterRequest::query()
                ->where('tenant_id', $tenantId)
                ->whereNotNull('number')
                ->whereYear('issued_at', $year)
                ->lockForUpdate()
                ->count();

            $seq = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

            return "{$seq}/{$letterTypeCode}/{$tenantCode}/{$romanMonth}/{$year}";
        });
    }
}
