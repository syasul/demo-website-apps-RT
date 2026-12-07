<?php

namespace App\Filament\Widgets;

use App\Domain\Complaint\Models\Complaint;
use App\Domain\Finance\Models\Invoice;
use App\Domain\Letter\Models\LetterRequest;
use App\Domain\Resident\Models\Resident;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RtStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Warga Aktif', Resident::query()->where('is_active', true)->count()),
            Stat::make('Surat Menunggu', LetterRequest::query()->whereIn('status', ['submitted', 'verified'])->count()),
            Stat::make('Tagihan Belum Lunas', Invoice::query()->where('status', 'unpaid')->count()),
            Stat::make('Pengaduan Terbuka', Complaint::query()->whereIn('status', ['open', 'in_progress'])->count()),
        ];
    }
}
