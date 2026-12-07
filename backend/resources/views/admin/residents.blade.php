@extends('layouts.admin')

@section('title', 'Data Warga — RT Pro')
@section('heading', 'Data Warga')

@section('content')
<div class="rounded-xl bg-white border border-slate-200 p-6">
    <h2 class="font-semibold text-slate-800 mb-4">Tambah Warga Baru</h2>
    <form method="POST" action="{{ route('admin.residents.store') }}" class="grid sm:grid-cols-4 gap-3 text-sm">
        @csrf
        <input type="text" name="nik" placeholder="NIK (16 digit)" required maxlength="16"
               class="rounded-lg border border-slate-300 px-3 py-2">
        <input type="text" name="name" placeholder="Nama Lengkap" required
               class="rounded-lg border border-slate-300 px-3 py-2">
        <select name="gender" class="rounded-lg border border-slate-300 px-3 py-2">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 font-semibold text-white hover:bg-teal-700">
            Simpan Warga
        </button>
    </form>
</div>

<div class="rounded-xl bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
        <tr>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">NIK (Masked)</th>
            <th class="px-4 py-3">JK</th>
            <th class="px-4 py-3">Status Tinggal</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($residents as $r)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $r->name }}</td>
                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $r->maskedNik() }}</td>
                <td class="px-4 py-3">{{ $r->gender }}</td>
                <td class="px-4 py-3">{{ $r->residence_status }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data warga.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
