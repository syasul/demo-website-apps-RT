<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RT Pro Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
        <div class="px-6 py-5 border-b border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tight text-teal-400">RT Pro</a>
            <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()?->tenant?->name ?? 'Panel Pengurus' }}</p>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.residents', 'label' => 'Data Warga'],
                    ['route' => 'admin.letters', 'label' => 'Surat Pengantar'],
                    ['route' => 'admin.finance', 'label' => 'Iuran & Kas'],
                    ['route' => 'admin.announcements', 'label' => 'Pengumuman'],
                    ['route' => 'admin.complaints', 'label' => 'Pengaduan'],
                ];
            @endphp
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs($item['route']) ? 'bg-teal-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            <div class="font-medium text-slate-200">{{ auth()->user()?->name }}</div>
            <div class="mt-2">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-rose-400 hover:text-rose-300 font-medium">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-800">@yield('heading', 'Dashboard')</h1>
            <a href="{{ url('/') }}" class="text-sm text-teal-700 hover:underline">Lihat Halaman Depan</a>
        </header>

        <div class="p-8 space-y-6">
            @if(session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
