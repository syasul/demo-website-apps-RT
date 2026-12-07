<?php

use App\Support\FormatHelper;
use Carbon\CarbonImmutable;

it('formats rupiah correctly', function (): void {
    expect(FormatHelper::rupiah(150000))->toBe('Rp 150.000')
        ->and(FormatHelper::rupiah(150000, false))->toBe('150.000');
});

it('converts UTC timestamp to WIB', function (): void {
    $utc = CarbonImmutable::parse('2026-12-07 10:00:00', 'UTC');

    expect(FormatHelper::toWib($utc))->toBe('07 Dec 2026 17:00 WIB');
});
