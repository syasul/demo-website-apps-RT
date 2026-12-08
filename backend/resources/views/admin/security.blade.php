@extends('layouts.admin')

@section('title', 'Tamu & Ronda — RT Pro')
@section('heading', 'Keamanan, Tamu & Jadwal Ronda')

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900 text-sm">Daftar Tamu Wajib Lapor</h2>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($guests as $g)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $g->name }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $g->host_address }} • {{ $g->purpose }}</div>
                    </div>
                    <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-semibold text-teal-700">Aktif</span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-slate-400">Belum ada laporan tamu.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900 text-sm">Jadwal Ronda</h2>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($patrols as $p)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $p->shift }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $p->patrol_date?->format('d M Y') }} • {{ $p->notes ?? 'Pos Utama' }}</div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $p->status }}</span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-slate-400">Belum ada jadwal ronda.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
