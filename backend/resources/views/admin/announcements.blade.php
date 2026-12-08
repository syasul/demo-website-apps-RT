@extends('layouts.admin')

@section('title', 'Pengumuman — RT Pro')
@section('heading', 'Pengumuman Warga')

@section('content')
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <h2 class="font-bold text-slate-900 text-sm mb-4">Buat Pengumuman Baru</h2>
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3 text-sm">
        @csrf
        <input type="text" name="title" placeholder="Judul Pengumuman" required
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
        <textarea name="body" rows="3" placeholder="Isi pengumuman untuk seluruh warga..." required
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none"></textarea>
        <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700 shadow-xs transition">
            Publikasikan Pengumuman
        </button>
    </form>
</div>

<div class="space-y-3">
    @forelse($announcements as $item)
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-slate-900">{{ $item->title }}</h3>
                <span class="text-xs text-slate-400">{{ $item->published_at?->diffForHumans() }}</span>
            </div>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $item->body }}</p>
        </div>
    @empty
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-10 text-center text-sm text-slate-400">Belum ada pengumuman.</div>
    @endforelse
</div>
@endsection
