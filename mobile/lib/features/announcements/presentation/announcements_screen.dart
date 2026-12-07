import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';

final announcementsProvider = FutureProvider.autoDispose<List<dynamic>>((
  ref,
) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/announcements');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

class AnnouncementsScreen extends ConsumerWidget {
  const AnnouncementsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncItems = ref.watch(announcementsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Pengumuman & Agenda')),
      body: asyncItems.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Gagal memuat pengumuman: $e')),
        data: (items) {
          if (items.isEmpty) {
            return const Center(child: Text('Belum ada pengumuman.'));
          }
          return ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: items.length,
            itemBuilder: (context, i) {
              final item = items[i] as Map<String, dynamic>;
              return Card(
                child: ListTile(
                  leading: Icon(
                    item['is_pinned'] == true
                        ? Icons.push_pin
                        : Icons.campaign_outlined,
                  ),
                  title: Text((item['title'] as String?) ?? ''),
                  subtitle: Text(
                    (item['body'] as String?) ?? '',
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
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
