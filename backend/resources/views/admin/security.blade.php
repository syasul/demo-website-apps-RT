@extends('layouts.admin')

@section('title', 'Tamu & Ronda — RT Pro')
@section('heading', 'Keamanan, Tamu & Jadwal Ronda')

@section('content')
<!-- KPI Summary -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Tamu Sedang Menginap</span>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-emerald-700">{{ $stats['active_guests'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Belum check-out</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Total Kunjungan Tamu</span>
            <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-slate-900">{{ $stats['total_guests'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Tercatat di buku tamu</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Jadwal Ronda Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-amber-600">{{ $stats['scheduled_patrols'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Menunggu giliran jaga</div>
    </div>

    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500">Ronda Terlaksana</span>
            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
            </span>
        </div>
        <div class="mt-3 text-3xl font-extrabold text-indigo-700">{{ $stats['completed_patrols'] }}</div>
        <div class="mt-1 text-[11px] text-slate-400">Shift selesai</div>
    </div>
</div>

<!-- Section 1: Buku Tamu Wajib Lapor -->
<div class="space-y-4">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-slate-900 text-sm">Catat Tamu Wajib Lapor (&gt;24 Jam)</h2>
                <p class="text-xs text-slate-500">Token QR verifikasi satpam akan dibuat otomatis saat disimpan.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.guests.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 text-sm">
            @csrf
            <input type="text" name="name" placeholder="Nama Tamu" required
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <input type="text" name="phone" placeholder="No. HP (opsional)"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <input type="text" name="host_address" placeholder="Alamat Tuan Rumah" required
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <input type="text" name="purpose" placeholder="Keperluan" required
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <input type="date" name="expected_leave_at" title="Perkiraan Keluar"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700 transition">
                + Catat Tamu
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Daftar Tamu Wajib Lapor</h3>
            <span class="text-xs text-slate-400">{{ $guests->count() }} catatan terbaru</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">Tamu</th>
                    <th class="px-6 py-3.5">Tujuan &amp; Keperluan</th>
                    <th class="px-6 py-3.5">Waktu Masuk</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($guests as $g)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full {{ $g->left_at === null ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($g->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $g->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $g->phone ?? 'Tanpa No. HP' }} • QR: <span class="font-mono">{{ substr((string) $g->qr_token, 0, 8) }}</span></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-800">{{ $g->host_address }}</div>
                            <div class="text-xs text-slate-500">{{ $g->purpose }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-600">
                            <div>{{ \App\Support\FormatHelper::toWib($g->arrived_at) }}</div>
                            @if($g->expected_leave_at)
                                <div class="text-slate-400">Est. keluar: {{ $g->expected_leave_at->format('d M Y') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($g->left_at === null)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Menginap
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                    Sudah Keluar
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($g->left_at === null)
                                <form method="POST" action="{{ route('admin.guests.checkout', $g) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition">
                                        Check-out
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">{{ $g->left_at->format('d M H:i') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400">Belum ada tamu tercatat.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section 2: Jadwal Ronda -->
<div class="space-y-4">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <div class="mb-4">
            <h2 class="font-bold text-slate-900 text-sm">Tambah Jadwal Ronda</h2>
            <p class="text-xs text-slate-500">Atur giliran jaga pos keamanan malam untuk petugas &amp; warga.</p>
        </div>
        <form method="POST" action="{{ route('admin.patrols.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
            @csrf
            <input type="date" name="patrol_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <select name="shift" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                <option value="Malam (22:00 - 04:00)">Malam (22:00 - 04:00)</option>
                <option value="Sore (16:00 - 22:00)">Sore (16:00 - 22:00)</option>
                <option value="Pagi (06:00 - 14:00)">Pagi (06:00 - 14:00)</option>
            </select>
            <select name="assigned_user_id" required class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>
            <input type="text" name="notes" placeholder="Pos / Catatan (mis. Pos Utama)"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 font-semibold text-white hover:bg-slate-800 transition">
                + Tambah Jadwal
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Jadwal Ronda &amp; Absensi Pos</h3>
            <span class="text-xs text-slate-400">{{ $patrols->count() }} jadwal</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($patrols as $p)
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/60 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] uppercase tracking-wider text-teal-300 font-bold">{{ $p->patrol_date?->format('M') }}</span>
                            <span class="text-base font-extrabold leading-none">{{ $p->patrol_date?->format('d') }}</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $p->assignedUser->name ?? 'Petugas Ronda' }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $p->shift }} • {{ $p->notes ?? 'Pos Utama RT' }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        @php
                            $badge = match($p->status) {
                                'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                'absent' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                'swapped' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
                                default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                            };
                        @endphp
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $badge }}">
                            {{ $p->status }}
                        </span>

                        @if($p->status !== 'completed')
                            <form method="POST" action="{{ route('admin.patrols.status', $p) }}" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                        @if($p->status === 'scheduled')
                            <form method="POST" action="{{ route('admin.patrols.status', $p) }}" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="absent">
                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                                    Absen
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada jadwal ronda.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
