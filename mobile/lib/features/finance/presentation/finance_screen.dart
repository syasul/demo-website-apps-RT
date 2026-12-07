import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:intl/intl.dart';

import '../../../core/network/api_client.dart';

final cashSummaryProvider = FutureProvider.autoDispose<Map<String, dynamic>>((
  ref,
) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/reports/cash-public');
  return (res.data?['data'] as Map<String, dynamic>?) ?? {};
});

final invoicesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/invoices');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

class FinanceScreen extends ConsumerWidget {
  const FinanceScreen({super.key});

  String _rupiah(num value) => NumberFormat.currency(
    locale: 'id_ID',
    symbol: 'Rp ',
    decimalDigits: 0,
  ).format(value);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final summaryAsync = ref.watch(cashSummaryProvider);
    final invoicesAsync = ref.watch(invoicesProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Iuran & Kas RT')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          summaryAsync.when(
            loading: () => const LinearProgressIndicator(),
            error: (e, _) => Card(
              child: ListTile(title: Text('Ringkasan kas gagal dimuat: $e')),
            ),
            data: (sum) => Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Transparansi Kas RT',
                      style: Theme.of(context).textTheme.titleMedium,
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Saldo Kas: ${_rupiah((sum['total_balance'] as num?) ?? 0)}',
                    ),
                    Text(
                      'Pemasukan: ${_rupiah((sum['total_income'] as num?) ?? 0)}',
                    ),
                    Text(
                      'Pengeluaran: ${_rupiah((sum['total_expense'] as num?) ?? 0)}',
                    ),
                  ],
                ),
              ),
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'Daftar Tagihan',
            style: Theme.of(context).textTheme.titleMedium,
          ),
          const SizedBox(height: 8),
          invoicesAsync.when(
            loading: () => const Center(child: CircularProgressIndicator()),
            error: (e, _) => Text('Gagal memuat tagihan: $e'),
            data: (items) {
              if (items.isEmpty) {
                return const Text('Belum ada tagihan.');
              }
              return Column(
                children: items.map((raw) {
                  final inv = raw as Map<String, dynamic>;
                  final fee = inv['fee_type'] as Map<String, dynamic>?;
                  return Card(
                    child: ListTile(
                      leading: const Icon(Icons.receipt_long_outlined),
                      title: Text((fee?['name'] as String?) ?? 'Iuran'),
                      subtitle: Text(
                        'Periode: ${inv['period'] ?? '-'} • Status: ${inv['status'] ?? '-'}',
                      ),
                      trailing: Text(_rupiah((inv['amount'] as num?) ?? 0)),
                    ),
                  );
                }).toList(),
              );
            },
          ),
        ],
      ),
    );
  }
}
