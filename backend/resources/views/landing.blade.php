<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RT Pro — Administrasi Digital RT/RW</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-slate-900 antialiased">
<header class="border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <span class="text-xl font-bold text-teal-700">RT Pro</span>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('verify.page') }}" class="text-slate-600 hover:text-slate-900">Verifikasi Surat</a>
            <a href="{{ route('admin.login') }}" class="rounded-lg bg-teal-600 px-4 py-2 font-medium text-white hover:bg-teal-700">Masuk Pengurus</a>
        </div>
    </div>
</header>

<section class="max-w-6xl mx-auto px-6 py-20 text-center">
    <span class="inline-block rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">SaaS Multi-RT & White-Label</span>
    <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900">
        Digitalisasi Administrasi RT/RW dalam Satu Platform
    </h1>
    <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">
        Kelola data warga terenkripsi, surat pengantar QR, iuran & kas transparan, pengumuman, hingga pengaduan warga dari web admin dan aplikasi mobile.
    </p>
    <div class="mt-8 flex justify-center gap-4">
        <a href="{{ route('admin.login') }}" class="rounded-lg bg-teal-600 px-6 py-3 font-semibold text-white hover:bg-teal-700">
            Coba Web Admin Demo
        </a>
        <a href="{{ route('verify.page') }}" class="rounded-lg border border-slate-300 px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50">
            Cek Keaslian Surat
        </a>
    </div>
</section>

<section class="bg-slate-50 py-16">
    <div class="max-w-6xl mx-auto px-6 grid sm:grid-cols-3 gap-6">
        <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-100">
            <h3 class="font-bold text-slate-900">Surat Pengantar + QR</h3>
            <p class="mt-2 text-sm text-slate-600">Penomoran otomatis anti-bentrok, alur persetujuan pengurus, dan verifikasi publik via QR.</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-100">
            <h3 class="font-bold text-slate-900">Iuran & Kas Transparan</h3>
            <p class="mt-2 text-sm text-slate-600">Tagihan bulanan otomatis, pencatatan tunai & gateway, serta buku kas immutable.</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm border border-slate-100">
            <h3 class="font-bold text-slate-900">Aman & Patuh UU PDP</h3>
            <p class="mt-2 text-sm text-slate-600">NIK & No. KK terenkripsi di database, masking otomatis, serta isolasi penuh antar tenant RT.</p>
        </div>
    </div>
</section>
</body>
</html>
