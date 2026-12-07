@extends('layouts.admin')

@section('title', 'Iuran & Kas — RT Pro')
@section('heading', 'Iuran & Kas RT')

@section('content')
<div class="grid sm:grid-cols-3 gap-4">
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs text-slate-500">Total Pemasukan</div>
        <div class="mt-1 text-xl font-bold text-emerald-700">{{ \App\Support\FormatHelper::rupiah($summary['income']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs text-slate-500">Total Pengeluaran</div>
        <div class="mt-1 text-xl font-bold text-rose-700">{{ \App\Support\FormatHelper::rupiah($summary['expense']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-5 border border-slate-200">
        <div class="text-xs text-slate-500">Saldo Kas</div>
        <div class="mt-1 text-xl font-bold text-teal-700">{{ \App\Support\FormatHelper::rupiah($summary['balance']) }}</div>
    </div>
</div>

<div class="rounded-xl bg-white border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
        <tr>
            <th class="px-4 py-3">Jenis Iuran</th>
            <th class="px-4 py-3">Periode</th>
            <th class="px-4 py-3">Nominal</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($invoices as $inv)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $inv->feeType->name ?? 'Iuran' }}</td>
                <td class="px-4 py-3">{{ $inv->period }}</td>
                <td class="px-4 py-3">{{ \App\Support\FormatHelper::rupiah($inv->amount) }}</td>
                <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs">{{ $inv->status }}</span></td>
                <td class="px-4 py-3 text-right">
                    @if($inv->status !== 'paid')
                        <form method="POST" action="{{ route('admin.invoices.pay', $inv) }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded bg-emerald-600 px-3 py-1 text-xs font-medium text-white hover:bg-emerald-700">Tandai Lunas (Tunai)</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada tagihan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
