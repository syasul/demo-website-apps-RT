<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat — RT Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }
    </script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex flex-col items-center justify-center p-4">
<div class="w-full max-w-lg bg-white rounded-2xl ring-1 ring-slate-200/80 p-8 shadow-sm">
    <div class="flex items-center justify-between mb-5">
        <a href="{{ url('/') }}" class="flex items-center gap-2 text-sm font-bold text-teal-700">
            <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs font-extrabold">RT</span>
            <span>RT Pro</span>
        </a>
        <a href="{{ url('/') }}" class="text-xs font-medium text-slate-500 hover:text-slate-800">← Beranda</a>
    </div>

    <h1 class="text-xl font-extrabold text-slate-900">Verifikasi Keaslian Surat</h1>
    <p class="text-sm text-slate-500 mt-1">Masukkan token verifikasi yang tertera pada surat / QR code.</p>

    <form method="GET" action="{{ route('verify.page') }}" class="mt-5 flex gap-2">
        <input type="text" name="token" value="{{ $token }}" placeholder="Tempel token verifikasi..."
               class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
        <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
            Cek
        </button>
    </form>

    @if($token !== '' && $letter === null)
        <div class="mt-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
            <div class="font-bold">Dokumen Tidak Valid</div>
            <p class="mt-0.5 text-xs">Token tidak ditemukan atau surat belum diterbitkan secara resmi.</p>
        </div>
    @elseif($letter !== null)
        <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-5 text-sm space-y-2">
            <div class="flex items-center gap-2 font-bold text-emerald-800">
                <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs">✓</span>
                <span>Dokumen Sah &amp; Terverifikasi</span>
            </div>
            <div class="pt-2 border-t border-emerald-200/70 space-y-1 text-xs text-emerald-950">
                <div><span class="text-emerald-700">Nomor:</span> <span class="font-mono font-semibold">{{ $letter->number }}</span></div>
                <div><span class="text-emerald-700">Jenis Surat:</span> {{ $letter->type->name ?? '-' }}</div>
                <div><span class="text-emerald-700">Atas Nama:</span> {{ $letter->resident->name ?? '-' }}</div>
                <div><span class="text-emerald-700">Penerbit:</span> {{ $letter->tenant->name ?? '-' }}</div>
                @if($letter->issued_at)
                    <div><span class="text-emerald-700">Terbit:</span> {{ \App\Support\FormatHelper::toWib($letter->issued_at) }}</div>
                @endif
            </div>
        </div>
    @endif
</div>
</body>
</html>
