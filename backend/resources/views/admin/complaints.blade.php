@extends('layouts.admin')

@section('title', 'Pengaduan — RT Pro')
@section('heading', 'Pengaduan Warga')

@section('content')
<div class="rounded-xl bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
        <tr>
            <th class="px-4 py-3">Judul</th>
            <th class="px-4 py-3">Kategori</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Ubah Status</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($complaints as $c)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $c->title }}</td>
                <td class="px-4 py-3">{{ $c->category }}</td>
                <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs">{{ $c->status }}</span></td>
                <td class="px-4 py-3 text-right">
                    <form method="POST" action="{{ route('admin.complaints.status', $c) }}" class="inline-flex gap-2">
                        @csrf
                        <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                            @foreach(['open', 'in_progress', 'resolved', 'rejected'] as $st)
                                <option value="{{ $st }}" @selected($c->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded bg-slate-800 px-3 py-1 text-xs text-white hover:bg-slate-700">Simpan</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pengaduan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
