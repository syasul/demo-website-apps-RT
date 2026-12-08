import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';

final complaintsProvider = FutureProvider.autoDispose<List<dynamic>>((
  ref,
) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/complaints');
  return (res.data?['data'] as List<dynamic>?) ?? [];
});

class ComplaintsScreen extends ConsumerWidget {
  const ComplaintsScreen({super.key});

  Future<void> _showCreateDialog(BuildContext context, WidgetRef ref) async {
    final titleController = TextEditingController();
    final descController = TextEditingController();
    String category = 'kebersihan';

    final submitted = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Buat Pengaduan'),
        content: StatefulBuilder(
          builder: (ctx, setState) => Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: category,
                decoration: const InputDecoration(labelText: 'Kategori'),
                items: const [
                  DropdownMenuItem(
                    value: 'kebersihan',
                    child: Text('Kebersihan'),
                  ),
                  DropdownMenuItem(value: 'keamanan', child: Text('Keamanan')),
                  DropdownMenuItem(
                    value: 'infrastruktur',
                    child: Text('Infrastruktur'),
                  ),
                  DropdownMenuItem(value: 'lainnya', child: Text('Lainnya')),
                ],
                onChanged: (v) {
                  if (v != null) setState(() => category = v);
                },
              ),
              const SizedBox(height: 12),
              TextField(
                controller: titleController,
                decoration: const InputDecoration(labelText: 'Judul'),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: descController,
                maxLines: 3,
                decoration: const InputDecoration(labelText: 'Deskripsi'),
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
            child: const Text('Kirim'),
          ),
        ],
      ),
    );

    if (submitted == true &&
        titleController.text.trim().isNotEmpty &&
        descController.text.trim().isNotEmpty) {
      try {
        final dio = ref.read(dioProvider);
        await dio.post<Map<String, dynamic>>(
          '/complaints',
          data: {
            'category': category,
            'title': titleController.text.trim(),
            'description': descController.text.trim(),
          },
        );
        ref.invalidate(complaintsProvider);
      } on DioException catch (e) {
        if (context.mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Gagal mengirim pengaduan: ${e.message}')),
          );
        }
      }
    }

    titleController.dispose();
    descController.dispose();
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final asyncItems = ref.watch(complaintsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Pengaduan Warga')),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showCreateDialog(context, ref),
        icon: const Icon(Icons.add),
        label: const Text('Lapor'),
      ),
      body: asyncItems.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Gagal memuat pengaduan: $e')),
        data: (items) {
          if (items.isEmpty) {
            return const Center(child: Text('Belum ada pengaduan.'));
          }
          return ListView.builder(
            padding: const EdgeInsets.all(16),
            itemCount: items.length,
            itemBuilder: (context, i) {
              final item = items[i] as Map<String, dynamic>;
              return Card(
                child: ListTile(
                  leading: const Icon(Icons.report_problem_outlined),
                  title: Text((item['title'] as String?) ?? ''),
                  subtitle: Text(
                    '${item['category'] ?? '-'} • Status: ${item['status'] ?? '-'}',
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
