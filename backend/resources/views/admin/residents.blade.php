@extends('layouts.admin')

@section('title', 'Data Warga — RT Pro')
@section('heading', 'Data Warga & Kartu Keluarga')

@section('content')
<!-- Demografi Ringkas -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Total Warga Aktif</div>
        <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $demoStats['total'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Kartu Keluarga (KK)</div>
        <div class="mt-2 text-3xl font-extrabold text-teal-700">{{ $demoStats['households'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Laki-laki</div>
        <div class="mt-2 text-3xl font-extrabold text-sky-700">{{ $demoStats['male'] }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Perempuan</div>
        <div class="mt-2 text-3xl font-extrabold text-pink-600">{{ $demoStats['female'] }}</div>
    </div>
</div>

<!-- Tambah Warga -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <h2 class="font-bold text-slate-900 text-sm mb-4">Tambah Warga Baru</h2>
    <form method="POST" action="{{ route('admin.residents.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 text-sm">
        @csrf
        <input type="text" name="nik" placeholder="NIK (16 digit)" required maxlength="16"
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
        <input type="text" name="name" placeholder="Nama Lengkap" required
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
        <select name="gender" class="rounded-xl border border-slate-300 px-3.5 py-2.5 bg-white focus:border-teal-600 focus:outline-none">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        <input type="text" name="occupation" placeholder="Pekerjaan"
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
        <select name="residence_status" class="rounded-xl border border-slate-300 px-3.5 py-2.5 bg-white focus:border-teal-600 focus:outline-none">
            <option value="tetap">Tetap</option>
            <option value="kontrak">Kontrak</option>
            <option value="kos">Kos</option>
        </select>
        <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700 shadow-xs transition">
            + Simpan Warga
        </button>
    </form>
</div>

<!-- Tabel Warga -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm font-bold text-slate-900">Daftar Warga ({{ $residents->count() }})</div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.residents') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama..."
                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-600 focus:outline-none">
                <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs">
                    <option value="">Semua Status</option>
                    <option value="tetap" @selected(($statusFilter ?? '') === 'tetap')>Tetap</option>
                    <option value="kontrak" @selected(($statusFilter ?? '') === 'kontrak')>Kontrak</option>
                    <option value="kos" @selected(($statusFilter ?? '') === 'kos')>Kos</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">Filter</button>
            </form>
            <a href="{{ route('admin.residents.export') }}" class="rounded-xl border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-100 transition">
                ↓ Export CSV
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Warga</th>
                <th class="px-6 py-3.5">NIK (Masked)</th>
                <th class="px-6 py-3.5">Pekerjaan &amp; Alamat</th>
                <th class="px-6 py-3.5">Status Tinggal</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($residents as $r)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(substr($r->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-slate-900">{{ $r->name }}</div>
                                <div class="text-xs text-slate-400">{{ $r->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $r->maskedNik() }}</td>
                    <td class="px-6 py-3.5">
                        <div class="text-slate-800 font-medium">{{ $r->occupation ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $r->household->address ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold capitalize text-slate-700">{{ $r->residence_status }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada data warga.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Mutasi Warga Masuk & Pindah -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <h2 class="font-bold text-slate-900 text-sm mb-4">Catat Mutasi Warga (Datang / Pindah / Lahir / Meninggal)</h2>
        <form method="POST" action="{{ route('admin.residents.mutations.store') }}" class="space-y-3 text-sm">
            @csrf
            <select name="resident_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5">
                @foreach($residents as $res)
                    <option value="{{ $res->id }}">{{ $res->name }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-3">
                <select name="type" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5">
                    <option value="datang">Warga Datang</option>
                    <option value="pindah">Warga Pindah</option>
                    <option value="lahir">Kelahiran</option>
                    <option value="meninggal">Meninggal Dunia</option>
                </select>
                <input type="date" name="mutation_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required
                       class="rounded-xl border border-slate-300 px-3.5 py-2.5">
            </div>
            <input type="text" name="notes" placeholder="Catatan mutasi (mis. Pindah ke Jakarta)"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5">
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white hover:bg-slate-800 transition">
                Simpan Catatan Mutasi
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-900 text-sm">Riwayat Mutasi Warga</div>
        <div class="divide-y divide-slate-100 text-sm">
            @forelse($mutations as $m)
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $m->resident->name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $m->mutation_date->format('d M Y') }} • {{ $m->notes ?? '-' }}</div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold uppercase text-slate-700">{{ $m->type }}</span>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-slate-400">Belum ada catatan mutasi warga.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
