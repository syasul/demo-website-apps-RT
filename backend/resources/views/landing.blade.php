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
            <a href="#cara-kerja" class="hover:text-teal-700 transition">Cara Kerja</a>
            <a href="#harga" class="hover:text-teal-700 transition">Paket Harga</a>
            <a href="#testimoni" class="hover:text-teal-700 transition">Testimoni</a>
            <a href="{{ route('verify.page') }}" class="hover:text-teal-700 transition">Verifikasi Surat</a>
        </nav>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('admin.login') }}" class="rounded-xl bg-teal-600 px-4 py-2 font-semibold text-white hover:bg-teal-700 shadow-xs transition">
                Coba Demo
            </a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="relative overflow-hidden pt-16 pb-24 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-teal-50 via-white to-white">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <span class="inline-flex items-center gap-2 rounded-full bg-teal-50 px-4 py-1.5 text-xs font-semibold text-teal-800 ring-1 ring-inset ring-teal-600/20">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Platform SaaS Multi-RT &amp; Lisensi White-Label
        </span>
        <h1 class="mt-6 text-4xl sm:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.08]">
            Satu Aplikasi untuk Seluruh<br class="hidden sm:inline">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-600">Administrasi &amp; Kas RT/RW</span>
        </h1>
        <p class="mt-5 max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed">
            Hentikan rekap manual di buku tulis dan grup chat yang tenggelam. Kelola data warga terenkripsi, surat pengantar ber-QR, iuran QRIS/tunai, kas transparan, hingga keamanan ronda dalam satu platform.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3.5">
            <a href="{{ route('admin.login') }}" class="rounded-xl bg-slate-900 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-slate-900/15 hover:bg-slate-800 transition">
                Buka Demo Web Admin →
            </a>
            <a href="#harga" class="rounded-xl border border-slate-300 bg-white px-7 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                Lihat Paket &amp; Harga
            </a>
        </div>

        <!-- Rich Interactive Dashboard Mockup -->
        <div class="mt-14 rounded-3xl bg-slate-900 p-2.5 sm:p-4 shadow-2xl ring-1 ring-slate-900/10 text-left">
            <div class="rounded-2xl bg-slate-50 overflow-hidden border border-slate-200/80">
                <!-- Window Topbar -->
                <div class="bg-white px-5 py-3 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-3 rounded-md bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-500">https://demo-apps-rt.inxdvi.com/admin</span>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Live Demo Aktif</span>
                </div>

                <!-- Mockup Body -->
                <div class="grid md:grid-cols-12">
                    <div class="hidden md:block md:col-span-3 bg-white border-r border-slate-200 p-4 space-y-1.5 text-xs">
                        <div class="px-3 py-2 rounded-lg bg-teal-50 text-teal-700 font-bold">Dashboard</div>
                        <div class="px-3 py-2 rounded-lg text-slate-600">Data Warga (342)</div>
                        <div class="px-3 py-2 rounded-lg text-slate-600">Surat Pengantar (3)</div>
                        <div class="px-3 py-2 rounded-lg text-slate-600">Iuran &amp; Kas RT</div>
                        <div class="px-3 py-2 rounded-lg text-slate-600">Pengumuman &amp; Agenda</div>
                        <div class="px-3 py-2 rounded-lg text-slate-600">Tamu &amp; Ronda</div>
                    </div>
                    <div class="md:col-span-9 p-5 space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="rounded-xl bg-white p-3.5 ring-1 ring-slate-200/80">
                                <div class="text-[11px] text-slate-500 font-semibold">Warga Aktif</div>
                                <div class="mt-1 text-xl font-extrabold text-slate-900">342</div>
                            </div>
                            <div class="rounded-xl bg-white p-3.5 ring-1 ring-slate-200/80">
                                <div class="text-[11px] text-slate-500 font-semibold">Surat Terbit</div>
                                <div class="mt-1 text-xl font-extrabold text-teal-700">128</div>
                            </div>
                            <div class="rounded-xl bg-white p-3.5 ring-1 ring-slate-200/80">
                                <div class="text-[11px] text-slate-500 font-semibold">Iuran Lunas</div>
                                <div class="mt-1 text-xl font-extrabold text-emerald-600">94%</div>
                            </div>
                            <div class="rounded-xl bg-white p-3.5 ring-1 ring-slate-200/80">
                                <div class="text-[11px] text-slate-500 font-semibold">Saldo Kas</div>
                                <div class="mt-1 text-xl font-extrabold text-slate-900">Rp 14,8 Jt</div>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80">
                                <div class="text-xs font-bold text-slate-800 mb-3">Tren Kas 6 Bulan</div>
                                <div class="flex items-end gap-2 h-24">
                                    @foreach([55, 70, 62, 80, 88, 95] as $h)
                                        <div class="flex-1 flex flex-col justify-end h-full gap-1">
                                            <div class="w-full rounded-t bg-teal-500" style="height: {{ $h }}%"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200/80 space-y-2 text-xs">
                                <div class="font-bold text-slate-800">Antrean Surat Terbaru</div>
                                <div class="flex justify-between py-1 border-b border-slate-100"><span>Domisili — Budi S.</span><span class="text-emerald-600 font-semibold">issued</span></div>
                                <div class="flex justify-between py-1 border-b border-slate-100"><span>Usaha — Hendra W.</span><span class="text-amber-600 font-semibold">submitted</span></div>
                                <div class="flex justify-between py-1"><span>KTP/KK — Fajar N.</span><span class="text-teal-600 font-semibold">verified</span></div>
                            </div>
                        </div>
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
            <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Fitur Lengkap</span>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Dirancang Khusus untuk Pengurus &amp; Warga Indonesia</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">Setiap peran — Ketua RT, Sekretaris, Bendahara, Keamanan, Ketua RW, dan Warga — mendapat hak akses yang tepat.</p>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $features = [
                    ['color' => 'bg-teal-50 text-teal-600', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'title' => 'Data Warga Terenkripsi (UU PDP)', 'desc' => 'NIK & No. KK terenkripsi at-rest dengan masking otomatis (3501********0001) serta isolasi data ketat antar tenant RT.'],
                    ['color' => 'bg-emerald-50 text-emerald-600', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Surat Pengantar + QR Verifikasi', 'desc' => 'Penomoran otomatis anti-bentrok, alur persetujuan digital, serta halaman verifikasi publik agar surat tidak bisa dipalsukan.'],
                    ['color' => 'bg-amber-50 text-amber-600', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Iuran Otomatis & Kas Immutable', 'desc' => 'Tagihan bulanan otomatis tiap tanggal 1, bayar tunai atau QRIS/VA, dan buku kas permanen yang tidak bisa dihapus diam-diam.'],
                    ['color' => 'bg-indigo-50 text-indigo-600', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Tamu Menginap & Jadwal Ronda', 'desc' => 'Warga lapor tamu >24 jam dari ponsel, dapatkan QR untuk satpam, serta kelola jadwal ronda & tukar giliran secara adil.'],
                    ['color' => 'bg-rose-50 text-rose-600', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'title' => 'Pengumuman, Agenda & Pengaduan', 'desc' => 'Broadcast pengumuman penting, RSVP kerja bakti, dan tangani keluhan warga dengan status progres yang transparan.'],
                    ['color' => 'bg-sky-50 text-sky-600', 'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'title' => 'Web Admin + Aplikasi Mobile', 'desc' => 'Pengurus kelola dari browser desktop/HP, warga akses mudah lewat aplikasi Android & iOS berbasis Flutter.'],
                ];
            @endphp
            @foreach($features as $f)
                <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl {{ $f['color'] }} flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}" /></svg>
                    </div>
                    <h3 class="font-bold text-slate-900">{{ $f['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3 Steps -->
<section id="cara-kerja" class="py-16 bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-extrabold">Siap Jalan dalam 3 Langkah</h2>
            <p class="mt-2 text-sm text-slate-400">Tanpa ribet setup server atau pelatihan panjang.</p>
        </div>
        <div class="mt-10 grid md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
                <div class="text-teal-400 font-extrabold text-2xl">01</div>
                <h3 class="mt-2 font-bold">Daftar &amp; Atur Profil RT</h3>
                <p class="mt-1.5 text-sm text-slate-300">Masukkan kode RT/RW, kop surat, dan jenis iuran bulanan dalam 5 menit.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
                <div class="text-teal-400 font-extrabold text-2xl">02</div>
                <h3 class="mt-2 font-bold">Undang Warga &amp; Pengurus</h3>
                <p class="mt-1.5 text-sm text-slate-300">Bagikan kode RT agar warga mendaftar mandiri atau input data warga langsung dari web.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-6">
                <div class="text-teal-400 font-extrabold text-2xl">03</div>
                <h3 class="mt-2 font-bold">Administrasi &amp; Kas Otomatis</h3>
                <p class="mt-1.5 text-sm text-slate-300">Setujui surat dari HP, pantau kas transparan, dan terima laporan bulanan otomatis.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing -->
<section id="harga" class="py-20 bg-slate-50 border-b border-slate-200/70">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Investasi Terjangkau untuk Kas RT</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">Pilih langganan SaaS bulanan atau lisensi putus white-label untuk perumahan &amp; RW.</p>
        </div>

        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-white p-7 ring-1 ring-slate-200 shadow-xs flex flex-col">
                <div class="text-sm font-bold text-slate-500">Starter RT</div>
                <div class="mt-3 text-3xl font-extrabold text-slate-900">Rp 49.000<span class="text-sm font-medium text-slate-500">/bln</span></div>
                <p class="mt-2 text-xs text-slate-500">Cocok untuk RT rintisan hingga 100 warga.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-600 flex-1">
                    <li>✓ Maks. 100 data warga</li>
                    <li>✓ Surat pengantar &amp; verifikasi QR</li>
                    <li>✓ Buku kas &amp; pencatatan iuran</li>
                    <li>✓ Pengumuman &amp; pengaduan warga</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl border border-slate-300 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Coba Gratis 14 Hari</a>
            </div>

            <div class="rounded-2xl bg-slate-900 text-white p-7 ring-2 ring-teal-500 shadow-xl flex flex-col relative">
                <span class="absolute -top-3 right-6 rounded-full bg-teal-400 px-3 py-0.5 text-[11px] font-bold text-slate-950">Paling Populer</span>
                <div class="text-sm font-bold text-teal-300">RT Pro</div>
                <div class="mt-3 text-3xl font-extrabold">Rp 99.000<span class="text-sm font-medium text-slate-400">/bln</span></div>
                <p class="mt-2 text-xs text-slate-400">Lengkap untuk RT aktif hingga 500 warga.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-200 flex-1">
                    <li>✓ Maks. 500 data warga</li>
                    <li>✓ Tagihan otomatis + QRIS/VA</li>
                    <li>✓ Aplikasi mobile Android &amp; iOS</li>
                    <li>✓ Modul tamu, ronda &amp; pengaduan</li>
                    <li>✓ Dukungan prioritas WhatsApp</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl bg-teal-400 py-2.5 text-sm font-bold text-slate-950 hover:bg-teal-300 transition">Buka Demo Sekarang</a>
            </div>

            <div class="rounded-2xl bg-white p-7 ring-1 ring-slate-200 shadow-xs flex flex-col">
                <div class="text-sm font-bold text-slate-500">Paket RW / White-Label</div>
                <div class="mt-3 text-3xl font-extrabold text-slate-900">Custom</div>
                <p class="mt-2 text-xs text-slate-500">Untuk 1 RW (banyak RT) atau server mandiri.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-600 flex-1">
                    <li>✓ Warga &amp; RT tanpa batas</li>
                    <li>✓ Dashboard agregat Ketua RW</li>
                    <li>✓ Domain &amp; logo branding sendiri</li>
                    <li>✓ Installer Docker 1-perintah</li>
                </ul>
                <a href="{{ route('admin.login') }}" class="mt-8 block text-center rounded-xl border border-slate-300 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Konsultasi White-Label</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="testimoni" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Dipercaya Pengurus Lingkungan</h2>
            <p class="mt-2 text-sm text-slate-600">Dampak nyata digitalisasi administrasi RT/RW.</p>
        </div>
        <div class="mt-10 grid md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-200/80">
                <p class="text-sm text-slate-700 leading-relaxed">"Dulu warga harus datang malam-malam minta surat pengantar. Sekarang cukup ajukan dari HP, saya approve dalam 1 menit."</p>
                <div class="mt-4 text-xs font-bold text-slate-900">Pak Andri — Ketua RT 01 / RW 05</div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-200/80">
                <p class="text-sm text-slate-700 leading-relaxed">"Rekap iuran dan laporan kas bulanan jadi jauh lebih rapi. Warga juga percaya karena transparansi kas bisa dicek kapan saja."</p>
                <div class="mt-4 text-xs font-bold text-slate-900">Ibu Rina — Bendahara RT 01</div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-200/80">
                <p class="text-sm text-slate-700 leading-relaxed">"Sebagai Ketua RW, saya bisa memantau perkembangan jumlah warga dan kas seluruh RT di bawah RW dalam satu layar."</p>
                <div class="mt-4 text-xs font-bold text-slate-900">Pak Hendra — Ketua RW 05 Sukamaju</div>
            </div>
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
