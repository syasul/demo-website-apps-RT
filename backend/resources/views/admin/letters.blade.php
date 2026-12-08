@extends('layouts.admin')

@section('title', 'Surat Pengantar — RT Pro')
@section('heading', 'Surat Pengantar')

@section('content')
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Nomor Surat</th>
                <th class="px-6 py-3.5">Jenis Surat</th>
                <th class="px-6 py-3.5">Pemohon</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($letters as $letter)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $letter->number ?? 'Menunggu penomoran' }}</td>
                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $letter->type->name ?? '-' }}</td>
                    <td class="px-6 py-3.5 text-slate-700">{{ $letter->resident->name ?? '-' }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset
                            {{ $letter->status === 'issued' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : ($letter->status === 'rejected' ? 'bg-rose-50 text-rose-700 ring-rose-600/20' : 'bg-amber-50 text-amber-700 ring-amber-600/20') }}">
                            {{ $letter->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        @if(in_array($letter->status, ['submitted', 'verified'], true))
                            <form method="POST" action="{{ route('admin.letters.approve', $letter) }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-lg bg-teal-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-teal-700 transition">Setujui & Terbitkan</button>
                            </form>
                        @elseif($letter->status === 'issued' && $letter->verify_token)
                            <a href="{{ url('/verify?token=' . $letter->verify_token) }}" target="_blank" class="inline-flex items-center gap-1 rounded-lg border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-100 transition">
                                Cek Verifikasi
                            </a>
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
