import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';

final guestsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/guests');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

final patrolsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/patrol-schedules');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

class SecurityScreen extends ConsumerWidget {
  const SecurityScreen({super.key});

  Future<void> _showReportGuestDialog(
    BuildContext context,
    WidgetRef ref,
  ) async {
    final nameCtrl = TextEditingController();
    final hostCtrl = TextEditingController();
    final purposeCtrl = TextEditingController();

    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Lapor Tamu Menginap'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: nameCtrl,
              decoration: const InputDecoration(labelText: 'Nama Tamu'),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: hostCtrl,
              decoration: const InputDecoration(labelText: 'Alamat Tuan Rumah'),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: purposeCtrl,
              decoration: const InputDecoration(labelText: 'Keperluan'),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Simpan'),
          ),
        ],
      ),
    );

    if (ok == true &&
        nameCtrl.text.trim().isNotEmpty &&
        hostCtrl.text.trim().isNotEmpty &&
        purposeCtrl.text.trim().isNotEmpty) {
      try {
        final dio = ref.read(dioProvider);
        await dio.post<Map<String, dynamic>>(
          '/guests',
          data: {
            'name': nameCtrl.text.trim(),
            'host_address': hostCtrl.text.trim(),
            'purpose': purposeCtrl.text.trim(),
          },
        );
        ref.invalidate(guestsProvider);
      } on DioException catch (e) {
        if (context.mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Gagal mencatat tamu: ${e.message}')),
          );
        }
      }
    }

    nameCtrl.dispose();
    hostCtrl.dispose();
    purposeCtrl.dispose();
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final guestsAsync = ref.watch(guestsProvider);
    final patrolsAsync = ref.watch(patrolsProvider);

    return DefaultTabController(
      length: 2,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Tamu & Ronda'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'Tamu Wajib Lapor'),
              Tab(text: 'Jadwal Ronda'),
            ],
          ),
        ),
        floatingActionButton: FloatingActionButton.extended(
          onPressed: () => _showReportGuestDialog(context, ref),
          icon: const Icon(Icons.person_add_alt_1),
          label: const Text('Lapor Tamu'),
        ),
        body: TabBarView(
          children: [
            guestsAsync.when(
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Gagal memuat tamu: $e')),
              data: (items) {
                if (items.isEmpty) {
                  return const Center(child: Text('Belum ada tamu tercatat.'));
                }
                return ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: items.length,
                  itemBuilder: (ctx, i) {
                    final g = items[i] as Map<String, dynamic>;
                    return Card(
                      child: ListTile(
                        leading: const Icon(Icons.badge_outlined),
                        title: Text((g['name'] as String?) ?? '-'),
                        subtitle: Text(
                          '${g['host_address'] ?? '-'} • ${g['purpose'] ?? '-'}',
                        ),
                      ),
                    );
                  },
                );
              },
            ),
            patrolsAsync.when(
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Gagal memuat ronda: $e')),
              data: (items) {
                if (items.isEmpty) {
                  return const Center(child: Text('Belum ada jadwal ronda.'));
                }
                return ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: items.length,
                  itemBuilder: (ctx, i) {
                    final p = items[i] as Map<String, dynamic>;
                    return Card(
                      child: ListTile(
                        leading: const Icon(Icons.shield_outlined),
                        title: Text((p['shift'] as String?) ?? 'Ronda'),
                        subtitle: Text(
                          '${p['patrol_date'] ?? '-'} • Status: ${p['status'] ?? '-'}',
                        ),
                      ),
                    );
                  },
                );
              },
            ),
          ],
        ),
      ),
    );
  }
}
