@extends('layouts.admin')

@section('title', 'Dashboard — RT Pro')
@section('heading', 'Dashboard RT')

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs font-medium text-slate-500">Warga Aktif</div>
        <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['residents'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs font-medium text-slate-500">Surat Menunggu</div>
        <div class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['pending_letters'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs font-medium text-slate-500">Tagihan Belum Lunas</div>
        <div class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['unpaid_invoices'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs font-medium text-slate-500">Pengaduan Terbuka</div>
        <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['open_complaints'] }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs font-medium text-slate-500">Saldo Kas</div>
        <div class="mt-1 text-2xl font-bold text-teal-700">{{ \App\Support\FormatHelper::rupiah($stats['cash_balance']) }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-xl bg-white border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-800 mb-3">Pengajuan Surat Terbaru</h2>
        <div class="space-y-2 text-sm">
            @forelse($recentLetters as $letter)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                    <div>
                        <div class="font-medium">{{ $letter->type->name ?? 'Surat' }}</div>
                        <div class="text-xs text-slate-500">{{ $letter->resident->name ?? '-' }}</div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium">{{ $letter->status }}</span>
                </div>
            @empty
                <p class="text-slate-500">Belum ada pengajuan surat.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-800 mb-3">Pengaduan Terbaru</h2>
        <div class="space-y-2 text-sm">
            @forelse($recentComplaints as $complaint)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                    <div>
                        <div class="font-medium">{{ $complaint->title }}</div>
                        <div class="text-xs text-slate-500">{{ $complaint->category }}</div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium">{{ $complaint->status }}</span>
                </div>
            @empty
                <p class="text-slate-500">Belum ada pengaduan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
