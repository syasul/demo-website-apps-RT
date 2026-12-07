@extends('layouts.admin')

@section('title', 'Surat Pengantar — RT Pro')
@section('heading', 'Surat Pengantar')

@section('content')
<div class="rounded-xl bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
        <tr>
            <th class="px-4 py-3">Nomor</th>
            <th class="px-4 py-3">Jenis</th>
            <th class="px-4 py-3">Pemohon</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($letters as $letter)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">{{ $letter->number ?? '-' }}</td>
                <td class="px-4 py-3 font-medium">{{ $letter->type->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $letter->resident->name ?? '-' }}</td>
                <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs">{{ $letter->status }}</span></td>
                <td class="px-4 py-3 text-right space-x-2">
                    @if(in_array($letter->status, ['submitted', 'verified'], true))
                        <form method="POST" action="{{ route('admin.letters.approve', $letter) }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded bg-teal-600 px-3 py-1 text-xs font-medium text-white hover:bg-teal-700">Setujui</button>
                        </form>
                    @elseif($letter->status === 'issued' && $letter->verify_token)
                        <a href="{{ url('/verify?token=' . $letter->verify_token) }}" target="_blank" class="text-xs text-teal-700 hover:underline">Lihat Verifikasi</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan surat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
