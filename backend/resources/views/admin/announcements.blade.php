@extends('layouts.admin')

@section('title', 'Pengumuman & Agenda — RT Pro')
@section('heading', 'Pengumuman & Agenda Kegiatan RT')

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Pengumuman -->
    <div class="space-y-4">
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 text-sm mb-4">Buat Pengumuman Baru</h2>
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3 text-sm">
                @csrf
                <input type="text" name="title" placeholder="Judul Pengumuman" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                <textarea name="body" rows="3" placeholder="Isi pengumuman untuk seluruh warga..." required
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none"></textarea>
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700 shadow-xs transition">
                    Publikasikan Pengumuman
                </button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse($announcements as $item)
                <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm">{{ $item->title }}</h3>
                        <span class="text-xs text-slate-400">{{ $item->published_at?->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $item->body }}</p>
                </div>
            @empty
                <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-10 text-center text-sm text-slate-400">Belum ada pengumuman.</div>
            @endforelse
        </div>
    </div>

    <!-- Agenda Kegiatan -->
    <div class="space-y-4">
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 text-sm mb-4">Buat Agenda Kegiatan RT</h2>
            <form method="POST" action="{{ route('admin.events.store') }}" class="space-y-3 text-sm">
                @csrf
                <input type="text" name="title" placeholder="Nama Kegiatan (mis. Kerja Bakti)" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="location" placeholder="Lokasi (Balai RT)"
                           class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                    <input type="datetime-local" name="starts_at" required
                           class="rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                </div>
                <input type="text" name="description" placeholder="Keterangan singkat..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 font-semibold text-white hover:bg-slate-800 shadow-xs transition">
                    + Tambah Agenda
                </button>
            </form>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-900 text-sm">Daftar Agenda RT</div>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse($events as $ev)
                    <div class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $ev->title }}</div>
                        <div class="text-xs text-teal-700 font-semibold mt-0.5">{{ \App\Support\FormatHelper::toWib($ev->starts_at) }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $ev->location ?? 'Balai RT' }} • {{ $ev->description ?? '-' }}</div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-slate-400">Belum ada agenda kegiatan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
