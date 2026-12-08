<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RT Pro — Platform Administrasi Digital RT/RW Siap Pakai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="bg-white text-slate-900 font-sans antialiased selection:bg-teal-100 selection:text-teal-900">

<!-- Sticky Navbar -->
<header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-600 to-emerald-600 flex items-center justify-center text-white font-extrabold shadow-xs">
                RT
            </div>
            <span class="text-lg font-extrabold tracking-tight text-slate-900">RT Pro</span>
        </a>
        <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
            <a href="#fitur" class="hover:text-teal-700 transition">Fitur</a>
            <a href="#harga" class="hover:text-teal-700 transition">Paket Harga</a>
            <a href="#faq" class="hover:text-teal-700 transition">FAQ</a>
            <a href="{{ route('verify.page') }}" class="hover:text-teal-700 transition">Verifikasi Surat</a>
        </nav>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('admin.login') }}" class="rounded-xl bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-800 shadow-xs transition">
                Demo Admin
            </a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="relative overflow-hidden bg-gradient-to-b from-teal-50/50 via-white to-white pt-16 pb-20">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <span class="inline-flex items-center gap-2 rounded-full bg-teal-50 px-3.5 py-1 text-xs font-semibold text-teal-700 ring-1 ring-inset ring-teal-600/20">
            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
            SaaS Multi-RT &amp; White-Label Siap Pakai
        </span>
        <h1 class="mt-6 text-4xl sm:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.1]">
            Administrasi RT/RW Modern,<br class="hidden sm:inline">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-600">Cepat &amp; Transparan</span>
        </h1>
        <p class="mt-5 max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed">
            Tinggalkan pencatatan manual dan rekap Excel yang tercecer. Kelola data warga terenkripsi, surat pengantar QR, iuran bulanan, kas RT, hingga pengaduan warga dari satu platform.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3.5">
            <a href="{{ route('admin.login') }}" class="rounded-xl bg-teal-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-teal-700 transition">
                Coba Demo Web Admin →
            </a>
            <a href="#harga" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                Lihat Paket Harga
            </a>
        </div>

        <!-- Dashboard Mockup Preview -->
        <div class="mt-14 rounded-2xl bg-slate-900 p-2 sm:p-3 shadow-2xl ring-1 ring-slate-900/10">
            <div class="rounded-xl bg-slate-50 p-5 sm:p-7 text-left">
                <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-2 text-xs font-semibold text-slate-500">demo-apps-rt.inxdvi.com/admin</span>
                    </div>
                    <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-semibold text-teal-700">RT 01 / RW 05</span>
                </div>
                <div class="grid sm:grid-cols-4 gap-3 mt-5">
                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80">
                        <div class="text-[11px] text-slate-500 font-semibold">Warga Terdaftar</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900">342</div>
                    </div>
                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80">
                        <div class="text-[11px] text-slate-500 font-semibold">Surat Terbit</div>
                        <div class="mt-1 text-2xl font-extrabold text-teal-700">128</div>
                    </div>
                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80">
                        <div class="text-[11px] text-slate-500 font-semibold">Iuran Lunas</div>
                        <div class="mt-1 text-2xl font-extrabold text-emerald-600">94%</div>
                    </div>
                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80">
                        <div class="text-[11px] text-slate-500 font-semibold">Saldo Kas RT</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900">Rp 18,4 Jt</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Semua Kebutuhan Pengurus &amp; Warga</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">Dirancang khusus untuk alur kerja Ketua RT, Sekretaris, Bendahara, Petugas Keamanan, hingga Ketua RW.</p>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $features = [
                    ['title' => 'Data Warga Terenkripsi', 'desc' => 'NIK & No. KK terenkripsi di database dengan masking otomatis (3501********0001) sesuai standar UU PDP.'],
                    ['title' => 'Surat Pengantar + QR Verify', 'desc' => 'Penomoran otomatis anti-bentrok, alur verifikasi & persetujuan pengurus, serta halaman cek keaslian publik.'],
                    ['title' => 'Iuran & Buku Kas Immutable', 'desc' => 'Generator tagihan bulanan otomatis, catat tunai atau gateway (QRIS/VA), dan buku kas yang tidak bisa dimanipulasi.'],
                    ['title' => 'Tamu & Jadwal Ronda', 'desc' => 'Pencatatan tamu menginap, token QR tamu untuk petugas keamanan, serta jadwal ronda & tukar giliran.'],
                    ['title' => 'Pengumuman & Pengaduan', 'desc' => 'Siarkan pengumuman ke seluruh warga dan tangani pengaduan lingkungan dengan timeline status yang jelas.'],
                    ['title' => 'Multi-RT & Agregat RW', 'desc' => 'Satu platform untuk banyak RT terisolasi penuh, dilengkapi laporan agregat khusus untuk Ketua RW.'],
                ];
            @endphp
            @foreach($features as $f)
                <div class="rounded-2xl bg-slate-50/70 p-6 ring-1 ring-slate-200/80 hover:bg-white hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-sm mb-4">✓</div>
                    <h3 class="font-bold text-slate-900">{{ $f['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pricing -->
<section id="harga" class="py-20 bg-slate-50 border-y border-slate-200/70">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Pilihan Paket Fleksibel</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">Mulai dari langganan SaaS bulanan per RT hingga lisensi white-label untuk instansi/perumahan.</p>
        </div>

        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-white p-7 ring-1 ring-slate-200 shadow-xs flex flex-col">
                <div class="text-sm font-bold text-slate-500">Starter RT</div>
                <div class="mt-3 text-3xl font-extrabold text-slate-900">Rp 49.000<span class="text-sm font-medium text-slate-500">/bln</span></div>
                <p class="mt-2 text-xs text-slate-500">Cocok untuk RT rintisan hingga 100 warga.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-600 flex-1">
                    <li>✓ Maks. 100 data warga</li>
                    <li>✓ Surat pengantar &amp; verifikasi QR</li>
                    <li>✓ Buku kas &amp; iuran manual</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl border border-slate-300 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Coba Gratis 14 Hari</a>
            </div>

            <div class="rounded-2xl bg-slate-900 text-white p-7 ring-2 ring-teal-500 shadow-xl flex flex-col relative">
                <span class="absolute -top-3 right-6 rounded-full bg-teal-500 px-3 py-0.5 text-[11px] font-bold text-slate-950">Paling Populer</span>
                <div class="text-sm font-bold text-teal-300">RT Pro</div>
                <div class="mt-3 text-3xl font-extrabold">Rp 99.000<span class="text-sm font-medium text-slate-400">/bln</span></div>
                <p class="mt-2 text-xs text-slate-400">Lengkap untuk RT aktif hingga 500 warga.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-200 flex-1">
                    <li>✓ Maks. 500 data warga</li>
                    <li>✓ Tagihan otomatis + QRIS/VA</li>
                    <li>✓ Aplikasi mobile Android &amp; iOS</li>
                    <li>✓ Modul tamu, ronda &amp; pengaduan</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl bg-teal-500 py-2.5 text-sm font-bold text-slate-950 hover:bg-teal-400">Mulai Demo Sekarang</a>
            </div>

            <div class="rounded-2xl bg-white p-7 ring-1 ring-slate-200 shadow-xs flex flex-col">
                <div class="text-sm font-bold text-slate-500">Paket RW / White-Label</div>
                <div class="mt-3 text-3xl font-extrabold text-slate-900">Custom</div>
                <p class="mt-2 text-xs text-slate-500">Untuk 1 RW (banyak RT) atau server mandiri.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-600 flex-1">
                    <li>✓ Warga &amp; RT tanpa batas</li>
                    <li>✓ Dashboard agregat Ketua RW</li>
                    <li>✓ Domain &amp; branding sendiri</li>
                    <li>✓ Installer Docker siap deploy</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl border border-slate-300 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Tim</a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="py-20 bg-white">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 text-center">Pertanyaan Umum</h2>
        <div class="mt-8 space-y-3">
            <details class="group rounded-xl border border-slate-200 p-4 open:bg-slate-50">
                <summary class="font-semibold text-slate-900 cursor-pointer text-sm">Apakah data NIK dan Kartu Keluarga warga aman?</summary>
                <p class="mt-2 text-sm text-slate-600">Ya. NIK dan No. KK dienkripsi di level aplikasi sebelum disimpan ke database, dan tampil dalam format masked di antarmuka.</p>
            </details>
            <details class="group rounded-xl border border-slate-200 p-4 open:bg-slate-50">
                <summary class="font-semibold text-slate-900 cursor-pointer text-sm">Bagaimana cara mengecek keaslian surat pengantar?</summary>
                <p class="mt-2 text-sm text-slate-600">Setiap surat terbit memiliki token verifikasi unik yang dapat dicek tanpa login melalui halaman Verifikasi Surat atau scan QR di aplikasi mobile.</p>
            </details>
            <details class="group rounded-xl border border-slate-200 p-4 open:bg-slate-50">
                <summary class="font-semibold text-slate-900 cursor-pointer text-sm">Apakah bisa di-install di server atau VPS sendiri?</summary>
                <p class="mt-2 text-sm text-slate-600">Bisa. RT Pro dilengkapi Docker Compose produksi dan skrip installer otomatis untuk deployment di VPS Anda sendiri.</p>
            </details>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-slate-950 text-slate-400 py-10">
    <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
        <div class="font-semibold text-slate-200">RT Pro — Platform Administrasi Digital RT/RW</div>
        <div class="flex gap-5">
            <a href="{{ route('verify.page') }}" class="hover:text-white">Verifikasi Surat</a>
            <a href="{{ route('admin.login') }}" class="hover:text-white">Panel Pengurus</a>
        </div>
        <div>&copy; {{ date('Y') }} RT Pro. All rights reserved.</div>
    </div>
</footer>
</body>
</html>
