<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat — RT Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-lg bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <h1 class="text-xl font-bold text-slate-900">Verifikasi Keaslian Surat</h1>
    <p class="text-sm text-slate-500 mt-1">Masukkan token verifikasi yang tertera pada surat / QR code.</p>

    <form method="GET" action="{{ route('verify.page') }}" class="mt-4 flex gap-2">
        <input type="text" name="token" value="{{ $token }}" placeholder="Token verifikasi..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
            Cek
        </button>
    </form>

    @if($token !== '' && $letter === null)
        <div class="mt-6 rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
            Dokumen tidak ditemukan atau tidak sah.
        </div>
    @elseif($letter !== null)
        <div class="mt-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm space-y-1">
            <div class="font-bold text-emerald-800">Dokumen Sah & Terverifikasi</div>
            <div>Nomor: <span class="font-mono">{{ $letter->number }}</span></div>
            <div>Jenis: {{ $letter->type->name ?? '-' }}</div>
            <div>Nama: {{ $letter->resident->name ?? '-' }}</div>
            <div>Penerbit: {{ $letter->tenant->name ?? '-' }}</div>
        </div>
    @endif
</div>
</body>
</html>
