<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $letter->number ?? 'Surat Pengantar' }} — {{ $letter->tenant->name ?? 'RT Pro' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 px-4 text-slate-900">
<div class="no-print max-w-3xl mx-auto mb-4 flex items-center justify-between">
    <a href="{{ route('admin.letters') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Kembali ke Daftar Surat</a>
    <button onclick="window.print()" class="rounded-xl bg-teal-600 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-700 shadow-xs">
        Cetak / Simpan PDF
    </button>
</div>

<div class="max-w-3xl mx-auto bg-white p-10 sm:p-14 shadow-sm border border-slate-200">
    <!-- Kop Surat -->
    <div class="border-b-4 border-double border-slate-900 pb-4 text-center">
        <div class="text-xs font-bold uppercase tracking-widest text-slate-600">Pengurus Lingkungan</div>
        <h1 class="text-xl font-extrabold uppercase tracking-wide mt-0.5">{{ $letter->tenant->name ?? 'RT / RW' }}</h1>
        <p class="text-xs text-slate-600 mt-1">
            {{ $letter->tenant->address ?? '' }}
            @if($letter->tenant?->kelurahan) • Kel. {{ $letter->tenant->kelurahan }} @endif
            @if($letter->tenant?->kecamatan) • Kec. {{ $letter->tenant->kecamatan }} @endif
            @if($letter->tenant?->kota) • {{ $letter->tenant->kota }} @endif
        </p>
    </div>

    <!-- Judul Surat -->
    <div class="text-center mt-8">
        <h2 class="text-lg font-bold uppercase underline">{{ $letter->type->name ?? 'SURAT PENGANTAR' }}</h2>
        <div class="text-sm mt-1 font-mono">Nomor: {{ $letter->number ?? 'DRAFT' }}</div>
    </div>

    <!-- Isi Surat -->
    <div class="mt-8 text-sm leading-7 space-y-4">
        <p>Yang bertanda tangan di bawah ini, Pengurus <strong>{{ $letter->tenant->name ?? 'RT' }}</strong>, menerangkan dengan sebenarnya bahwa:</p>

        <table class="w-full text-sm my-4">
            <tr><td class="py-1 w-40 text-slate-600">Nama Lengkap</td><td class="py-1 font-semibold">: {{ $letter->resident->name ?? '-' }}</td></tr>
            <tr><td class="py-1 text-slate-600">NIK</td><td class="py-1 font-mono">: {{ $letter->resident?->maskedNik() ?? '-' }}</td></tr>
            <tr><td class="py-1 text-slate-600">Jenis Kelamin</td><td class="py-1">: {{ ($letter->resident->gender ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td class="py-1 text-slate-600">Pekerjaan</td><td class="py-1">: {{ $letter->resident->occupation ?? '-' }}</td></tr>
            <tr><td class="py-1 text-slate-600">Alamat</td><td class="py-1">: {{ $letter->resident->household->address ?? ($letter->tenant->address ?? '-') }}</td></tr>
            <tr><td class="py-1 text-slate-600">Keperluan</td><td class="py-1 font-semibold">: {{ $letter->data['keperluan'] ?? '-' }}</td></tr>
        </table>

        <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <!-- Tanda Tangan & QR -->
    <div class="mt-12 flex items-end justify-between gap-6">
        <div class="text-xs text-slate-500 max-w-xs">
            @if($letter->verify_token)
                @php $verifyUrl = url('/verify?token=' . $letter->verify_token); @endphp
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode($verifyUrl) }}"
                     alt="QR Verifikasi" class="w-24 h-24 border border-slate-200 p-1 rounded">
                <div class="mt-2 font-mono text-[10px] break-all">Token: {{ substr($letter->verify_token, 0, 20) }}...</div>
                <div>Scan QR untuk verifikasi keaslian dokumen.</div>
            @endif
        </div>
        <div class="text-center text-sm">
            <div>{{ $letter->tenant->kota ?? 'Indonesia' }}, {{ ($letter->issued_at ?? now())->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') }}</div>
            <div class="font-semibold mt-1">Ketua {{ $letter->tenant->name ?? 'RT' }}</div>
            <div class="h-20 flex items-center justify-center text-xs text-teal-700 italic">[Ditandatangani Secara Elektronik]</div>
            <div class="font-bold underline">{{ auth()->user()?->name ?? 'Pengurus RT' }}</div>
        </div>
    </div>
</div>
</body>
</html>
