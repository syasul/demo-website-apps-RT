@extends('layouts.admin')

@section('title', 'Pengaduan — RT Pro')
@section('heading', 'Pengaduan Warga')

@section('content')
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Judul Pengaduan</th>
                <th class="px-6 py-3.5">Kategori</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Ubah Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($complaints as $c)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $c->title }}</td>
                    <td class="px-6 py-3.5 capitalize text-slate-600">{{ $c->category }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset
                            {{ $c->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-700 ring-slate-600/15' }}">
                            {{ $c->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        <form method="POST" action="{{ route('admin.complaints.status', $c) }}" class="inline-flex gap-2">
                            @csrf
                            <select name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                @foreach(['open', 'in_progress', 'resolved', 'rejected'] as $st)
                                    <option value="{{ $st }}" @selected($c->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-700 transition">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada pengaduan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
