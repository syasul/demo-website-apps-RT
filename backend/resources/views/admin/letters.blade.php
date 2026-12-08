@extends('layouts.admin')

@section('title', 'Surat Pengantar — RT Pro')
@section('heading', 'Surat Pengantar & Verifikasi QR')

@section('content')
<!-- Buat Surat Baru -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <h2 class="font-bold text-slate-900 text-sm mb-4">Buat Pengajuan Surat Baru</h2>
    <form method="POST" action="{{ route('admin.letters.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
        @csrf
        <select name="type_id" required class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            @foreach($letterTypes as $lt)
                <option value="{{ $lt->id }}">{{ $lt->name }}</option>
            @endforeach
        </select>
        <select name="resident_id" required class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            @foreach($residents as $res)
                <option value="{{ $res->id }}">{{ $res->name }}</option>
            @endforeach
        </select>
        <input type="text" name="keperluan" placeholder="Keperluan surat (mis. Melamar kerja)" required
               class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
        <button type="submit" class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white hover:bg-teal-700 transition">
            + Buat Pengajuan
        </button>
    </form>
</div>

<!-- Daftar Surat -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Nomor Surat</th>
                <th class="px-6 py-3.5">Jenis &amp; Keperluan</th>
                <th class="px-6 py-3.5">Pemohon</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($letters as $letter)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $letter->number ?? 'Menunggu nomor' }}</td>
                    <td class="px-6 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $letter->type->name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $letter->data['keperluan'] ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-3.5 text-slate-700 font-medium">{{ $letter->resident->name ?? '-' }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset
                            {{ $letter->status === 'issued' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : ($letter->status === 'rejected' ? 'bg-rose-50 text-rose-700 ring-rose-600/20' : 'bg-amber-50 text-amber-700 ring-amber-600/20') }}">
                            {{ $letter->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                        @if(in_array($letter->status, ['submitted', 'verified'], true))
                            <form method="POST" action="{{ route('admin.letters.approve', $letter) }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700 transition">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('admin.letters.reject', $letter) }}" class="inline">
                                @csrf
                                <input type="hidden" name="reason" value="Data belum lengkap">
                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">Tolak</button>
                            </form>
                        @elseif($letter->status === 'issued')
                            <a href="{{ route('admin.letters.print', $letter) }}" target="_blank" class="inline-flex items-center rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 transition">
                                Cetak PDF
                            </a>
                            @if($letter->verify_token)
                                <a href="{{ url('/verify?token=' . $letter->verify_token) }}" target="_blank" class="inline-flex items-center rounded-lg border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-100 transition">
                                    QR Verify
                                </a>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada pengajuan surat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
