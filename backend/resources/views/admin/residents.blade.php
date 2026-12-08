@extends('layouts.admin')

@section('title', 'Data Warga — RT Pro')
@section('heading', 'Data Warga')

@section('content')
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <h2 class="font-bold text-slate-900 text-sm mb-4">Tambah Warga Baru</h2>
    <form method="POST" action="{{ route('admin.residents.store') }}" class="grid sm:grid-cols-4 gap-3 text-sm">
        @csrf
        <input type="text" name="nik" placeholder="NIK (16 digit)" required maxlength="16"
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
        <input type="text" name="name" placeholder="Nama Lengkap" required
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
        <select name="gender" class="rounded-xl border border-slate-300 px-3.5 py-2.5 bg-white focus:border-teal-600 focus:outline-none">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700 shadow-xs transition">
            + Simpan Warga
        </button>
    </form>
</div>

<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm font-bold text-slate-900">Daftar Warga ({{ $residents->count() }})</div>
        <form method="GET" action="{{ route('admin.residents') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama warga..."
                   class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-600 focus:outline-none">
            <button type="submit" class="rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">Cari</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Warga</th>
                <th class="px-6 py-3.5">NIK (Masked)</th>
                <th class="px-6 py-3.5">Jenis Kelamin</th>
                <th class="px-6 py-3.5">Status Tinggal</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($residents as $r)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($r->name, 0, 2)) }}
                            </div>
                            <span class="font-semibold text-slate-900">{{ $r->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $r->maskedNik() }}</td>
                    <td class="px-6 py-3.5 text-slate-600">{{ $r->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium capitalize text-slate-700">{{ $r->residence_status }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada data warga.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
