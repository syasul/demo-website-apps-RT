@extends('layouts.admin')

@section('title', 'Pengaturan RT — RT Pro')
@section('heading', 'Pengaturan Profil & Kop Surat RT')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
        <h2 class="font-bold text-slate-900 text-sm mb-4">Identitas &amp; Kop Surat RT/RW</h2>
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama RT / RW</label>
                <input type="text" name="name" value="{{ old('name', $tenant?->name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Sekretariat / Balai RT</label>
                <textarea name="address" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">{{ old('address', $tenant?->address) }}</textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kelurahan / Desa</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan', $tenant?->kelurahan) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $tenant?->kecamatan) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                    <input type="text" name="kota" value="{{ old('kota', $tenant?->kota) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ old('provinsi', $tenant?->provinsi) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 focus:border-teal-600 focus:outline-none">
                </div>
            </div>
            <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="space-y-4">
        <div class="rounded-2xl bg-slate-900 text-white p-6">
            <div class="text-xs font-semibold uppercase tracking-wider text-teal-300">Kode Registrasi Warga</div>
            <div class="mt-2 text-2xl font-mono font-extrabold tracking-wide">{{ $tenant?->code ?? '-' }}</div>
            <p class="mt-2 text-xs text-slate-300">Bagikan kode ini ke warga untuk mendaftar di aplikasi mobile RT Pro.</p>
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $tenant?->code }}'); this.innerText='Tersalin!'"
                    class="mt-4 w-full rounded-xl bg-teal-400 py-2 text-xs font-bold text-slate-950 hover:bg-teal-300 transition">
                Salin Kode RT
            </button>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 p-6 text-sm space-y-2">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Paket Langganan</div>
            <div class="text-lg font-extrabold text-slate-900">{{ $tenant?->plan?->name ?? 'RT Pro' }}</div>
            <div class="text-xs text-slate-500">Status: <span class="font-semibold text-emerald-700 uppercase">{{ $tenant?->status ?? 'active' }}</span></div>
            <div class="text-xs text-slate-500">Kuota Warga: <span class="font-semibold text-slate-800">{{ $tenant?->plan?->limits['max_residents'] ?? 'Unlimited' }}</span></div>
        </div>
    </div>
</div>
@endsection
