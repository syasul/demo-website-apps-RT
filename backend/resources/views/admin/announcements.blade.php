@extends('layouts.admin')

@section('title', 'Pengumuman — RT Pro')
@section('heading', 'Pengumuman Warga')

@section('content')
<div class="rounded-xl bg-white border border-slate-200 p-6">
    <h2 class="font-semibold text-slate-800 mb-4">Buat Pengumuman</h2>
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3 text-sm">
        @csrf
        <input type="text" name="title" placeholder="Judul Pengumuman" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2">
        <textarea name="body" rows="3" placeholder="Isi pengumuman..." required
                  class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
        <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 font-semibold text-white hover:bg-teal-700">
            Publikasikan
        </button>
    </form>
</div>

<div class="space-y-3">
    @forelse($announcements as $item)
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <h3 class="font-semibold text-slate-900">{{ $item->title }}</h3>
            <p class="mt-1 text-sm text-slate-600">{{ $item->body }}</p>
        </div>
    @empty
        <div class="rounded-xl bg-white border border-slate-200 p-6 text-center text-sm text-slate-500">Belum ada pengumuman.</div>
    @endforelse
</div>
@endsection
