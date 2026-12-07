import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

import '../../../core/network/api_client.dart';

class HomeScreen extends ConsumerWidget {
  const HomeScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('RT Pro — Beranda'),
        actions: [
          IconButton(
            tooltip: 'Keluar',
            icon: const Icon(Icons.logout),
            onPressed: () async {
              final storage = ref.read(secureStorageProvider);
              await storage.delete(key: 'auth_token');
              if (context.mounted) {
                context.go('/login');
              }
            },
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            child: ListTile(
              leading: const Icon(Icons.description_outlined),
              title: const Text('Surat Pengantar'),
              subtitle: const Text('Ajukan & lacak status surat RT'),
              trailing: const Icon(Icons.chevron_right),
              onTap: () => context.push('/letters'),
            ),
          ),
          Card(
            child: ListTile(
              leading: const Icon(Icons.payments_outlined),
              title: const Text('Iuran & Kas RT'),
              subtitle: const Text('Cek tagihan bulanan & transparansi kas'),
              trailing: const Icon(Icons.chevron_right),
              onTap: () => context.push('/finance'),
            ),
          ),
          Card(
            child: ListTile(
              leading: const Icon(Icons.campaign_outlined),
              title: const Text('Pengumuman & Agenda'),
              subtitle: const Text('Info terbaru & jadwal kerja bakti'),
              trailing: const Icon(Icons.chevron_right),
              onTap: () => context.push('/announcements'),
            ),
          ),
          Card(
            child: ListTile(
              leading: const Icon(Icons.report_problem_outlined),
              title: const Text('Pengaduan Warga'),
              subtitle: const Text('Laporkan keluhan lingkungan'),
              trailing: const Icon(Icons.chevron_right),
              onTap: () => context.push('/complaints'),
            ),
          ),
        ],
      ),
    );
  }
}
