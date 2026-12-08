@extends('layouts.admin')

@section('title', 'Panduan Penggunaan — RT Pro')
@section('heading', 'Panduan Penggunaan RT Pro')

@section('content')
<div class="rounded-2xl bg-gradient-to-r from-teal-700 to-emerald-700 p-6 text-white">
    <h2 class="text-xl font-extrabold">Panduan Cepat Pengurus RT/RW</h2>
    <p class="text-sm text-teal-100 mt-1">Ikuti langkah terstruktur berikut agar administrasi warga, surat, dan kas berjalan rapi tanpa harus membuat format dari nol.</p>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-6 space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-teal-600">1. Data KK, Warga &amp; Mutasi</div>
        <h3 class="font-bold text-slate-900">Mengelola Kependudukan</h3>
        <p class="text-sm text-slate-600 leading-relaxed">
            Buka menu <strong>Data Warga</strong> untuk menambah warga baru (NIK otomatis terenkripsi &amp; di-masking), mencari warga, mencatat mutasi warga <em>datang / pindah / lahir / meninggal</em>, serta export ke Excel/CSV kapan saja.
        </p>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-6 space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-teal-600">2. Iuran, Penunggak &amp; WhatsApp</div>
        <h3 class="font-bold text-slate-900">Tagihan &amp; Pengingat Otomatis</h3>
        <p class="text-sm text-slate-600 leading-relaxed">
            Di menu <strong>Iuran &amp; Kas</strong>, klik <strong>Generate Tagihan Bulan Ini</strong>. Warga yang belum membayar muncul di daftar tunggakan lengkap dengan tombol <strong>Kirim Pengingat WhatsApp</strong> 1-klik.
        </p>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-6 space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-teal-600">3. Administrasi &amp; Cetak Surat</div>
        <h3 class="font-bold text-slate-900">Surat Pengantar &amp; Serah Terima</h3>
        <p class="text-sm text-slate-600 leading-relaxed">
            Di menu <strong>Surat Pengantar</strong>, setujui pengajuan warga (termasuk Domisili, SKCK, Usaha, hingga <em>Berita Acara Serah Terima Pengurus RT</em>) untuk mendapatkan nomor resmi, lalu klik <strong>Cetak PDF</strong> dengan QR verifikasi.
        </p>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-6 space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-teal-600">4. Rekap &amp; Pertanggungjawaban</div>
        <h3 class="font-bold text-slate-900">Laporan Kas &amp; LPJ RT</h3>
        <p class="text-sm text-slate-600 leading-relaxed">
            Setiap akhir bulan atau masa bakti, buka <strong>Rekap &amp; Laporan</strong> untuk melihat rincian pemasukan/pengeluaran per kategori dan mencetak laporan pertanggungjawaban resmi RT.
        </p>
    </div>
</div>
@endsection
