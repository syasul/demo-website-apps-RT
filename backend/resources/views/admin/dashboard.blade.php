@extends('layouts.admin')

@section('title', 'Dashboard — RT Pro')
@section('heading', 'Ringkasan Operasional')

@section('content')
<!-- Welcome Banner -->
<div class="rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-teal-900 p-6 sm:p-7 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="text-xs font-semibold uppercase tracking-wider text-teal-300">Selamat Datang Kembali</div>
        <h2 class="text-xl sm:text-2xl font-bold mt-1">{{ auth()->user()?->name }}</h2>
        <p class="text-sm text-slate-300 mt-1">Pantau data warga, antrean surat pengantar, dan kondisi kas RT secara real-time.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.residents') }}" class="rounded-xl bg-white/10 hover:bg-white/20 px-4 py-2 text-xs font-semibold text-white transition">
            + Tambah Warga
        </a>
        <a href="{{ route('admin.letters') }}" class="rounded-xl bg-teal-500 hover:bg-teal-400 px-4 py-2 text-xs font-semibold text-slate-950 transition">
            Proses Surat ({{ $stats['pending_letters'] }})
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Warga Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['residents'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Terdaftar di RT ini</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Surat Menunggu</span>
            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-amber-600">{{ $stats['pending_letters'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Perlu persetujuan</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Tagihan Unpaid</span>
            <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-rose-600">{{ $stats['unpaid_invoices'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Iuran belum lunas</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Pengaduan Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['open_complaints'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Sedang ditangani</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Saldo Kas RT</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-2xl font-extrabold text-emerald-700 truncate">{{ \App\Support\FormatHelper::rupiah($stats['cash_balance']) }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Akumulasi rekening kas</div>
    </div>
</div>

<!-- Cashflow Summary Bar -->
@php
    $totalFlow = max(1, $stats['income'] + $stats['expense']);
    $incomePct = (int) round(($stats['income'] / $totalFlow) * 100);
    $expensePct = 100 - $incomePct;
@endphp
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
        <div>
            <h3 class="font-bold text-slate-900 text-sm">Arus Kas RT</h3>
            <p class="text-xs text-slate-500">Perbandingan total pemasukan dan pengeluaran kas</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-semibold">
            <span class="text-emerald-700">Masuk: {{ \App\Support\FormatHelper::rupiah($stats['income']) }}</span>
            <span class="text-rose-700">Keluar: {{ \App\Support\FormatHelper::rupiah($stats['expense']) }}</span>
        </div>
    </div>
    <div class="h-3 w-full rounded-full bg-slate-100 overflow-hidden flex">
        <div class="bg-emerald-500 h-full transition-all" style="width: {{ $stats['income'] + $stats['expense'] > 0 ? $incomePct : 50 }}%"></div>
        <div class="bg-rose-400 h-full transition-all" style="width: {{ $stats['income'] + $stats['expense'] > 0 ? $expensePct : 50 }}%"></div>
    </div>
</div>

<!-- Activity Lists -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Pengajuan Surat Terbaru</h3>
            <a href="{{ route('admin.letters') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($recentLetters as $letter)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50/60 transition">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $letter->type->name ?? 'Surat' }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $letter->resident->name ?? '-' }} • {{ $letter->number ?? 'Belum bernomor' }}</div>
                    </div>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset
                        {{ $letter->status === 'issued' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : ($letter->status === 'rejected' ? 'bg-rose-50 text-rose-700 ring-rose-600/20' : 'bg-amber-50 text-amber-700 ring-amber-600/20') }}">
                        {{ $letter->status }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada pengajuan surat.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Pengaduan Warga Terbaru</h3>
            <a href="{{ route('admin.complaints') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($recentComplaints as $complaint)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50/60 transition">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $complaint->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 capitalize">{{ $complaint->category }}</div>
                    </div>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset
                        {{ $complaint->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-700 ring-slate-600/15' }}">
                        {{ $complaint->status }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada pengaduan warga.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
