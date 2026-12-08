import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';

final lettersProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/letters');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

class LettersScreen extends ConsumerWidget {
  const LettersScreen({super.key});

  Future<void> _showRequestDialog(BuildContext context, WidgetRef ref) async {
    final dio = ref.read(dioProvider);
    List<dynamic> types = [];
    List<dynamic> residents = [];

    try {
      final results = await Future.wait([
        dio.get<Map<String, dynamic>>('/letter-types'),
        dio.get<Map<String, dynamic>>('/residents'),
      ]);
      types = (results[0].data?['data'] as List<dynamic>?) ?? [];
      residents = (results[1].data?['data'] as List<dynamic>?) ?? [];
    } on DioException catch (e) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Gagal memuat jenis surat: ${e.message}')),
        );
      }
      return;
    }

    if (types.isEmpty || residents.isEmpty || !context.mounted) {
      return;
    }

    String selectedTypeId =
        (types.first as Map<String, dynamic>)['id'] as String;
    String selectedResidentId =
        (residents.first as Map<String, dynamic>)['id'] as String;
    final purposeCtrl = TextEditingController();

    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Ajukan Surat Pengantar'),
        content: StatefulBuilder(
          builder: (ctx, setState) => Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: selectedTypeId,
                isExpanded: true,
                decoration: const InputDecoration(labelText: 'Jenis Surat'),
                items: types
                    .map(
                      (t) => DropdownMenuItem(
                        value: (t as Map<String, dynamic>)['id'] as String,
                        child: Text(
                          (t['name'] as String?) ?? '-',
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    )
                    .toList(),
                onChanged: (v) {
                  if (v != null) setState(() => selectedTypeId = v);
                },
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                initialValue: selectedResidentId,
                isExpanded: true,
                decoration: const InputDecoration(labelText: 'Pemohon'),
                items: residents
                    .map(
                      (r) => DropdownMenuItem(
                        value: (r as Map<String, dynamic>)['id'] as String,
                        child: Text(
                          (r['name'] as String?) ?? '-',
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                    )
                    .toList(),
                onChanged: (v) {
                  if (v != null) setState(() => selectedResidentId = v);
                },
              ),
              const SizedBox(height: 12),
              TextField(
                controller: purposeCtrl,
                decoration: const InputDecoration(labelText: 'Keperluan'),
              ),
            ],
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Ajukan'),
          ),
        ],
      ),
    );

    if (ok == true && purposeCtrl.text.trim().isNotEmpty) {
      try {
        final created = await dio.post<Map<String, dynamic>>(
          '/letters',
          data: {
            'type_id': selectedTypeId,
            'resident_id': selectedResidentId,
            'data': {'keperluan': purposeCtrl.text.trim()},
          },
        );
        final letterId =
            (created.data?['data'] as Map<String, dynamic>?)?['id'] as String?;
        if (letterId != null) {
          await dio.post<Map<String, dynamic>>('/letters/$letterId/submit');
        }
        ref.invalidate(lettersProvider);
      } on DioException catch (e) {
        if (context.mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Gagal mengajukan surat: ${e.message}')),
          );
        }
      }
    }

    purposeCtrl.dispose();
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncLetters = ref.watch(lettersProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Surat Pengantar')),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showRequestDialog(context, ref),
        icon: const Icon(Icons.add),
        label: const Text('Ajukan Surat'),
      ),
      body: RefreshIndicator(
        onRefresh: () async => ref.invalidate(lettersProvider),
        child: asyncLetters.when(
          loading: () => const Center(child: CircularProgressIndicator()),
          error: (err, _) => Center(child: Text('Gagal memuat surat: $err')),
          data: (items) {
            if (items.isEmpty) {
              return const Center(child: Text('Belum ada pengajuan surat.'));
            }
            return ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: items.length,
              itemBuilder: (context, i) {
                final item = items[i] as Map<String, dynamic>;
                final type = item['type'] as Map<String, dynamic>?;
                final status = (item['status'] as String?) ?? '-';
                final isIssued = status == 'issued';
                return Card(
                  margin: const EdgeInsets.only(bottom: 10),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: isIssued
                          ? const Color(0xFFD1FAE5)
                          : const Color(0xFFFEF3C7),
                      child: Icon(
                        isIssued ? Icons.verified : Icons.description_outlined,
                        color: isIssued
                            ? const Color(0xFF047857)
                            : const Color(0xFFB45309),
                      ),
                    ),
                    title: Text(
                      (type?['name'] as String?) ?? 'Surat Pengantar',
                      style: const TextStyle(fontWeight: FontWeight.w700),
                    ),
                    subtitle: Text(
                      'No: ${item['number'] ?? 'Menunggu nomor'}\nStatus: $status',
                    ),
                    isThreeLine: true,
                  ),
                );
              },
            );
          },
        ),
      ),
    );
  }
}
