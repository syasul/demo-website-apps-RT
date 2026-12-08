@extends('layouts.admin')

@section('title', 'Iuran & Kas — RT Pro')
@section('heading', 'Iuran & Kas RT')

@section('content')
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

<div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <tr>
                <th class="px-6 py-3.5">Jenis Iuran</th>
                <th class="px-6 py-3.5">Periode</th>
                <th class="px-6 py-3.5">Nominal</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($invoices as $inv)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $inv->feeType->name ?? 'Iuran' }}</td>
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
@endsection
