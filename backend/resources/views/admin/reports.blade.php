@extends('layouts.admin')

@section('title', 'Rekap & Laporan — RT Pro')
@section('heading', 'Rekap & Laporan Pertanggungjawaban RT')

@section('content')
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="font-bold text-slate-900 text-base">Laporan Pertanggungjawaban (LPJ) RT</h2>
        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi data warga, surat terbit, serta pemasukan &amp; pengeluaran kas RT.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.finance.export') }}" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-2 text-xs font-semibold text-teal-700 hover:bg-teal-100 transition">
            ↓ Export Kas CSV
        </a>
        <button onclick="window.print()" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
            Cetak Laporan RT
        </button>
    </div>
</div>

<!-- Ringkasan Eksekutif -->
<div class="grid sm:grid-cols-3 lg:grid-cols-6 gap-4">
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Warga Aktif</div>
        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totals['residents'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Total KK</div>
        <div class="mt-1 text-2xl font-extrabold text-teal-700">{{ $totals['households'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Surat Terbit</div>
        <div class="mt-1 text-2xl font-extrabold text-indigo-700">{{ $totals['letters_issued'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Total Pemasukan</div>
        <div class="mt-1 text-lg font-extrabold text-emerald-700">{{ \App\Support\FormatHelper::rupiah($totals['income']) }}</div>
    </div>
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Total Pengeluaran</div>
        <div class="mt-1 text-lg font-extrabold text-rose-700">{{ \App\Support\FormatHelper::rupiah($totals['expense']) }}</div>
    </div>
    <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200/80">
        <div class="text-[11px] text-slate-500 font-semibold">Saldo Kas Akhir</div>
        <div class="mt-1 text-lg font-extrabold text-slate-900">{{ \App\Support\FormatHelper::rupiah($totals['balance']) }}</div>
    </div>
</div>

<!-- Rekap Per Kategori -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-bold text-emerald-800 text-sm">Rincian Pemasukan per Kategori</div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($incomeByCategory as $row)
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="font-medium text-slate-800">{{ $row->category }}</span>
                    <span class="font-bold text-emerald-700">{{ \App\Support\FormatHelper::rupiah((int) $row->getAttribute('total')) }}</span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-slate-400">Belum ada pemasukan.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-bold text-rose-800 text-sm">Rincian Pengeluaran per Kategori</div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($expenseByCategory as $row)
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="font-medium text-slate-800">{{ $row->category }}</span>
                    <span class="font-bold text-rose-700">{{ \App\Support\FormatHelper::rupiah((int) $row->getAttribute('total')) }}</span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-slate-400">Belum ada pengeluaran.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
