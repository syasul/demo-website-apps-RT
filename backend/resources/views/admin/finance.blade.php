@extends('layouts.admin')

@section('title', 'Iuran & Kas — RT Pro')
@section('heading', 'Iuran Warga & Buku Kas RT')

@section('content')
<!-- Summary & Quick Actions -->
<div class="grid sm:grid-cols-3 gap-4">
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Total Pemasukan</div>
        <div class="mt-2 text-2xl font-extrabold text-emerald-700">{{ \App\Support\FormatHelper::rupiah($summary['income']) }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Total Pengeluaran</div>
        <div class="mt-2 text-2xl font-extrabold text-rose-700">{{ \App\Support\FormatHelper::rupiah($summary['expense']) }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200/80 shadow-xs">
        <div class="text-xs font-semibold text-slate-500">Saldo Kas Saat Ini</div>
        <div class="mt-2 text-2xl font-extrabold text-teal-700">{{ \App\Support\FormatHelper::rupiah($summary['balance']) }}</div>
    </div>
</div>

<!-- Catat Transaksi Kas -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h2 class="font-bold text-slate-900 text-sm">Catat Transaksi Kas (Immutable)</h2>
            <p class="text-xs text-slate-500">Setiap transaksi masuk/keluar tercatat permanen untuk transparansi warga.</p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.invoices.generate') }}">
                @csrf
                <button type="submit" class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
                    ⚡ Generate Tagihan Bulan Ini
                </button>
            </form>
            <a href="{{ route('admin.finance.export') }}" class="rounded-xl border border-teal-200 bg-teal-50 px-3.5 py-2 text-xs font-semibold text-teal-700 hover:bg-teal-100 transition">
                ↓ Export Kas CSV
            </a>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.cash.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 text-sm">
        @csrf
        <select name="account_id" required class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 focus:border-teal-600 focus:outline-none">
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
            @endforeach
        </select>
        <select name="type" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 focus:border-teal-600 focus:outline-none">
            <option value="income">Pemasukan (+)</option>
            <option value="expense">Pengeluaran (-)</option>
        </select>
        <input type="text" name="category" placeholder="Kategori (mis. Kebersihan)" required
               class="rounded-xl border border-slate-300 px-3 py-2.5 focus:border-teal-600 focus:outline-none">
        <input type="number" name="amount" placeholder="Nominal (Rp)" min="1" required
               class="rounded-xl border border-slate-300 px-3 py-2.5 focus:border-teal-600 focus:outline-none">
        <input type="date" name="transaction_date" value="{{ now('Asia/Jakarta')->toDateString() }}" required
               class="rounded-xl border border-slate-300 px-3 py-2.5 focus:border-teal-600 focus:outline-none">
        <input type="text" name="description" placeholder="Keterangan singkat" required
               class="rounded-xl border border-slate-300 px-3 py-2.5 focus:border-teal-600 focus:outline-none">
        <div class="sm:col-span-2 lg:col-span-6 flex justify-end">
            <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2 text-xs font-semibold text-white hover:bg-teal-700 transition">
                + Simpan Transaksi Kas
            </button>
        </div>
    </form>
</div>

<!-- Daftar Warga Belum Bayar + Pengingat WhatsApp -->
<div class="rounded-2xl bg-white ring-1 ring-rose-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-rose-100 bg-rose-50/40 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-rose-900 text-sm">Daftar Warga Belum Bayar ({{ $unpaidInvoices->count() }})</h2>
            <p class="text-xs text-rose-700">Kirim pesan pengingat iuran langsung via WhatsApp dalam 1 klik.</p>
        </div>
    </div>
    <div class="divide-y divide-slate-100 text-sm">
        @forelse($unpaidInvoices as $uInv)
            @php
                $residentName = $uInv->household?->residents->first()?->name ?? 'Bapak/Ibu Warga';
                $rawPhone = (string) ($uInv->household?->residents->first()?->phone ?? '');
                $waPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $rawPhone) ?? '') ?: '';
                $waMsg = urlencode("Assalamualaikum {$residentName}, pengingat iuran RT periode {$uInv->period} sebesar " . \App\Support\FormatHelper::rupiah($uInv->amount) . ". Terima kasih.");
            @endphp
            <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="font-semibold text-slate-900">{{ $residentName }}</div>
                    <div class="text-xs text-slate-500">{{ $uInv->household->address ?? '-' }} • Periode {{ $uInv->period }} • {{ \App\Support\FormatHelper::rupiah($uInv->amount) }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank"
                       class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                        Kirim WA Pengingat
                    </a>
                    <form method="POST" action="{{ route('admin.invoices.pay', $uInv) }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Lunasi
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-slate-400">Seluruh tagihan sudah lunas!</div>
        @endforelse
    </div>
</div>

<!-- Tagihan Iuran -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-900 text-sm">Tagihan Iuran Warga</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Jenis Iuran &amp; Alamat</th>
                <th class="px-6 py-3.5">Periode</th>
                <th class="px-6 py-3.5">Nominal</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($invoices as $inv)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $inv->feeType->name ?? 'Iuran' }}</div>
                        <div class="text-xs text-slate-400">{{ $inv->household->address ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-3.5 text-slate-600">{{ $inv->period }}</td>
                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ \App\Support\FormatHelper::rupiah($inv->amount) }}</td>
                    <td class="px-6 py-3.5">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset
                            {{ $inv->status === 'paid' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-rose-600/20' }}">
                            {{ $inv->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        @if($inv->status !== 'paid')
                            <form method="POST" action="{{ route('admin.invoices.pay', $inv) }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">Tandai Lunas (Tunai)</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada tagihan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Buku Kas -->
<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 font-bold text-slate-900 text-sm">Mutasi Buku Kas Terbaru</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Tanggal</th>
                <th class="px-6 py-3.5">Kategori &amp; Keterangan</th>
                <th class="px-6 py-3.5 text-right">Nominal</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($transactions as $tx)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">{{ $tx->transaction_date->format('d M Y') }}</td>
                    <td class="px-6 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $tx->category }}</div>
                        <div class="text-xs text-slate-500">{{ $tx->description }}</div>
                    </td>
                    <td class="px-6 py-3.5 text-right font-bold whitespace-nowrap {{ $tx->type === 'income' ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $tx->type === 'income' ? '+' : '-' }} {{ \App\Support\FormatHelper::rupiah($tx->amount) }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400">Belum ada transaksi kas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
