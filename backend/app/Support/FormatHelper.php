<?php

namespace App\Support;

use Carbon\CarbonInterface;

final class FormatHelper
{
    /**
     * Format nominal angka ke format Rupiah (e.g. "Rp 150.000").
     */
    public static function rupiah(int|float $amount, bool $withPrefix = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');

        return $withPrefix ? "Rp {$formatted}" : $formatted;
    }

    /**
     * Konversi timestamp UTC ke WIB (Asia/Jakarta).
     */
    public static function toWib(CarbonInterface $date, string $format = 'd M Y H:i'): string
    {
        return $date->copy()->setTimezone('Asia/Jakarta')->format($format).' WIB';
    }
}
