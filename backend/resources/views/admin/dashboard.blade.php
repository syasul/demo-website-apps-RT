@extends('layouts.admin')

@section('title', 'Dashboard — RT Pro')
@section('heading', 'Ringkasan Operasional')

@section('content')
<!-- Welcome Banner -->
<div class="rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-teal-900 p-6 sm:p-7 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="text-xs font-semibold uppercase tracking-wider text-teal-300">{{ auth()->user()?->tenant?->name ?? 'RT Pro' }}</div>
        <h2 class="text-xl sm:text-2xl font-bold mt-1">Selamat Datang, {{ auth()->user()?->name }}</h2>
        <p class="text-sm text-slate-300 mt-1">Pantau data warga, antrean surat pengantar, dan arus kas RT secara real-time.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        @if($stats['residents'] <= 1)
            <form method="POST" action="{{ route('admin.seed-demo') }}">
                @csrf
                <button type="submit" class="rounded-xl bg-amber-400 hover:bg-amber-300 px-4 py-2 text-xs font-bold text-slate-950 transition">
                    ⚡ Isi Data Demo
                </button>
            </form>
        @endif
        <a href="{{ route('admin.residents') }}" class="rounded-xl bg-white/10 hover:bg-white/20 px-4 py-2 text-xs font-semibold text-white transition">
            + Tambah Warga
        </a>
        <a href="{{ route('admin.letters') }}" class="rounded-xl bg-teal-400 hover:bg-teal-300 px-4 py-2 text-xs font-bold text-slate-950 transition">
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
        <div class="mt-1 text-[11px] text-emerald-600 font-medium">Terverifikasi aktif</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Surat Menunggu</span>
            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-amber-600">{{ $stats['pending_letters'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Menunggu persetujuan</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Tagihan Unpaid</span>
            <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-rose-600">{{ $stats['unpaid_invoices'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">{{ $stats['paid_invoices'] }} sudah lunas</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Pengaduan Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['open_complaints'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Dalam penanganan</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Saldo Kas RT</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-2xl font-extrabold text-emerald-700 truncate">{{ \App\Support\FormatHelper::rupiah($stats['cash_balance']) }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Buku kas teraudit</div>
    </div>
</div>

<!-- Collection Rate & Demographics -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Target Kolektibilitas Iuran Bulan Ini</h3>
                <p class="text-xs text-slate-500">
                    Terkumpul {{ \App\Support\FormatHelper::rupiah($stats['month_paid']) }} dari {{ \App\Support\FormatHelper::rupiah($stats['month_total']) }}
                </p>
            </div>
            <span class="text-2xl font-extrabold text-teal-700">{{ $stats['collection_rate'] }}%</span>
        </div>
        <div class="h-3 w-full rounded-full bg-slate-100 overflow-hidden">
            <div class="h-full bg-gradient-to-r from-teal-500 to-emerald-500 rounded-full transition-all" style="width: {{ $stats['collection_rate'] }}%"></div>
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-sm">Komposisi Demografi Warga</h3>
            <p class="text-xs text-slate-500 mt-0.5">Total {{ $stats['residents'] }} warga aktif terdaftar</p>
        </div>
        <div class="flex gap-3 text-center">
            <div class="rounded-xl bg-sky-50 px-4 py-2">
                <div class="text-lg font-extrabold text-sky-700">{{ $stats['male'] }}</div>
                <div class="text-[11px] font-semibold text-sky-600">Laki-laki</div>
            </div>
            <div class="rounded-xl bg-pink-50 px-4 py-2">
                <div class="text-lg font-extrabold text-pink-600">{{ $stats['female'] }}</div>
                <div class="text-[11px] font-semibold text-pink-500">Perempuan</div>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Charts -->
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Tren Arus Kas (6 Bulan Terakhir)</h3>
                <p class="text-xs text-slate-500">Pemasukan iuran vs pengeluaran operasional RT</p>
            </div>
            <a href="{{ route('admin.finance') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Detail kas →</a>
        </div>
        <div class="h-64">
            <canvas id="cashflowChart"></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6 flex flex-col justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-sm">Rasio Pembayaran Iuran</h3>
            <p class="text-xs text-slate-500">Status tagihan bulan berjalan</p>
        </div>
        <div class="h-48 my-3 flex items-center justify-center">
            <canvas id="invoiceChart"></canvas>
        </div>
        <div class="grid grid-cols-2 gap-2 text-center pt-3 border-t border-slate-100 text-xs">
            <div class="rounded-xl bg-emerald-50 py-2">
                <div class="font-extrabold text-emerald-700 text-base">{{ $stats['paid_invoices'] }}</div>
                <div class="text-emerald-700/80">Lunas</div>
            </div>
            <div class="rounded-xl bg-rose-50 py-2">
                <div class="font-extrabold text-rose-700 text-base">{{ $stats['unpaid_invoices'] }}</div>
                <div class="text-rose-700/80">Belum Lunas</div>
            </div>
        </div>
    </div>
</div>

<!-- Activity & Upcoming Events -->
<div class="grid lg:grid-cols-3 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Pengajuan Surat Terbaru</h3>
            <a href="{{ route('admin.letters') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Semua →</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($recentLetters as $letter)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50/60 transition">
                    <div class="min-w-0 pr-2">
                        <div class="font-semibold text-slate-900 truncate">{{ $letter->type->name ?? 'Surat' }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 truncate">{{ $letter->resident->name ?? '-' }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset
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
            <h3 class="font-bold text-slate-900 text-sm">Pengaduan Warga</h3>
            <a href="{{ route('admin.complaints') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Semua →</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($recentComplaints as $complaint)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50/60 transition">
                    <div class="min-w-0 pr-2">
                        <div class="font-semibold text-slate-900 truncate">{{ $complaint->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 capitalize">{{ $complaint->category }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset
                        {{ $complaint->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-700 ring-slate-600/15' }}">
                        {{ $complaint->status }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada pengaduan warga.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Agenda Terdekat</h3>
            <a href="{{ route('admin.announcements') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Info →</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($upcomingEvents as $ev)
                <div class="px-6 py-3.5">
                    <div class="font-semibold text-slate-900">{{ $ev->title }}</div>
                    <div class="text-xs text-teal-700 font-medium mt-0.5">{{ \App\Support\FormatHelper::toWib($ev->starts_at) }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $ev->location ?? 'Balai RT' }}</div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada agenda mendatang.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
    const cashCtx = document.getElementById('cashflowChart');
    if (cashCtx) {
        new Chart(cashCtx, {
            type: 'bar',
            data: {
                labels: @json($chart['months']),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chart['income']),
                        backgroundColor: '#0d9488',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chart['expense']),
                        backgroundColor: '#f43f5e',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }

    const invCtx = document.getElementById('invoiceChart');
    if (invCtx) {
        new Chart(invCtx, {
            type: 'doughnut',
            data: {
                labels: ['Lunas', 'Belum Lunas'],
                datasets: [{
                    data: [{{ $stats['paid_invoices'] }}, {{ $stats['unpaid_invoices'] }}],
                    backgroundColor: ['#10b981', '#f43f5e'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
@endsection
