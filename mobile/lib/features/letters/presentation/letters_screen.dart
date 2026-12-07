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

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncLetters = ref.watch(lettersProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Surat Pengantar')),
      body: asyncLetters.when(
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
              return Card(
                child: ListTile(
                  leading: const Icon(Icons.description_outlined),
                  title: Text((type?['name'] as String?) ?? 'Surat Pengantar'),
                  subtitle: Text(
                    'No: ${item['number'] ?? '-'} • Status: ${item['status'] ?? '-'}',
                  ),
                ),
              );
            },
          );
        },
      ),
    );
  }
}
