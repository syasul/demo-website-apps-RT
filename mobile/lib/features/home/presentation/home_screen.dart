import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';

import '../../../core/network/api_client.dart';

final meProvider = FutureProvider.autoDispose<Map<String, dynamic>>((
  ref,
) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/me');
  return (res.data?['data'] as Map<String, dynamic>?) ?? {};
});

final dashboardProvider = FutureProvider.autoDispose<Map<String, dynamic>>((
  ref,
) async {
  final dio = ref.watch(dioProvider);
  final res = await dio.get<Map<String, dynamic>>('/dashboard');
  return (res.data?['data'] as Map<String, dynamic>?) ?? {};
});

class HomeScreen extends ConsumerWidget {
  const HomeScreen({super.key});

  String _rupiah(num value) => NumberFormat.currency(
    locale: 'id_ID',
    symbol: 'Rp ',
    decimalDigits: 0,
  ).format(value);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final meAsync = ref.watch(meProvider);
    final dashAsync = ref.watch(dashboardProvider);
    final cs = Theme.of(context).colorScheme;

    return Scaffold(
      appBar: AppBar(
        title: const Text(
          'RT Pro',
          style: TextStyle(fontWeight: FontWeight.w800),
        ),
        actions: [
          IconButton(
            tooltip: 'Verifikasi Surat',
            icon: const Icon(Icons.qr_code_scanner),
            onPressed: () => context.push('/verify'),
          ),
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
      body: RefreshIndicator(
        onRefresh: () async {
          ref.invalidate(meProvider);
          ref.invalidate(dashboardProvider);
        },
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // Hero Profile Card
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  colors: [Color(0xFF0F172A), Color(0xFF0F766E)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  meAsync.when(
                    loading: () => const Text(
                      'Memuat profil...',
                      style: TextStyle(color: Colors.white70),
                    ),
                    error: (_, _) => const Text(
                      'Selamat Datang di RT Pro',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    data: (me) {
                      final roles = (me['roles'] as List<dynamic>?) ?? [];
                      final roleLabel = roles.isNotEmpty
                          ? roles.first.toString()
                          : 'warga';
                      return Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 10,
                              vertical: 4,
                            ),
                            decoration: BoxDecoration(
                              color: Colors.white.withValues(alpha: 0.15),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              roleLabel.toUpperCase(),
                              style: const TextStyle(
                                color: Color(0xFF5EEAD4),
                                fontSize: 11,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                          const SizedBox(height: 10),
                          Text(
                            (me['name'] as String?) ?? 'Warga RT Pro',
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 20,
                              fontWeight: FontWeight.w800,
                            ),
                          ),
                        ],
                      );
                    },
                  ),
                  const SizedBox(height: 16),
                  dashAsync.when(
                    loading: () => const SizedBox.shrink(),
                    error: (_, _) => const SizedBox.shrink(),
                    data: (d) => Row(
                      children: [
                        Expanded(
                          child: _StatPill(
                            label: 'Saldo Kas',
                            value: _rupiah((d['cash_balance'] as num?) ?? 0),
                          ),
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: _StatPill(
                            label: 'Unpaid',
                            value: '${d['unpaid_invoices_count'] ?? 0}',
                          ),
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: _StatPill(
                            label: 'Surat Proses',
                            value: '${d['pending_letters_count'] ?? 0}',
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            // Pinned Announcement Banner
            dashAsync.whenOrNull(
                  data: (d) {
                    final ann =
                        d['pinned_announcement'] as Map<String, dynamic>?;
                    if (ann == null) return const SizedBox.shrink();
                    return Padding(
                      padding: const EdgeInsets.only(top: 16),
                      child: Card(
                        color: const Color(0xFFFEF3C7),
                        child: ListTile(
                          leading: const Icon(
                            Icons.campaign,
                            color: Color(0xFFB45309),
                          ),
                          title: Text(
                            (ann['title'] as String?) ?? 'Pengumuman',
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 13,
                              color: Color(0xFF78350F),
                            ),
                          ),
                          subtitle: Text(
                            (ann['body'] as String?) ?? '',
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              fontSize: 12,
                              color: Color(0xFF92400E),
                            ),
                          ),
                          onTap: () => context.push('/announcements'),
                        ),
                      ),
                    );
                  },
                ) ??
                const SizedBox.shrink(),

            const SizedBox(height: 20),
            Text(
              'Layanan Utama',
              style: Theme.of(
                context,
              ).textTheme.titleMedium?.copyWith(fontWeight: FontWeight.w800),
            ),
            const SizedBox(height: 12),

            GridView.count(
              crossAxisCount: 2,
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              mainAxisSpacing: 12,
              crossAxisSpacing: 12,
              childAspectRatio: 1.25,
              children: [
                _MenuTile(
                  icon: Icons.description_outlined,
                  color: const Color(0xFF0F766E),
                  title: 'Surat Pengantar',
                  subtitle: 'Ajukan & lacak',
                  onTap: () => context.push('/letters'),
                ),
                _MenuTile(
                  icon: Icons.payments_outlined,
                  color: const Color(0xFF059669),
                  title: 'Iuran & Kas',
                  subtitle: 'Tagihan & saldo',
                  onTap: () => context.push('/finance'),
                ),
                _MenuTile(
                  icon: Icons.campaign_outlined,
                  color: const Color(0xFFD97706),
                  title: 'Pengumuman',
                  subtitle: 'Info & agenda RT',
                  onTap: () => context.push('/announcements'),
                ),
                _MenuTile(
                  icon: Icons.report_problem_outlined,
                  color: const Color(0xFFE11D48),
                  title: 'Pengaduan',
                  subtitle: 'Lapor keluhan',
                  onTap: () => context.push('/complaints'),
                ),
                _MenuTile(
                  icon: Icons.shield_outlined,
                  color: const Color(0xFF4F46E5),
                  title: 'Tamu & Ronda',
                  subtitle: 'Keamanan RT',
                  onTap: () => context.push('/security'),
                ),
                _MenuTile(
                  icon: Icons.qr_code_scanner,
                  color: cs.primary,
                  title: 'Cek Surat QR',
                  subtitle: 'Verifikasi publik',
                  onTap: () => context.push('/verify'),
                ),
              ],
            ),

            // Upcoming Event Card
            dashAsync.whenOrNull(
                  data: (d) {
                    final ev = d['next_event'] as Map<String, dynamic>?;
                    if (ev == null) return const SizedBox.shrink();
                    return Padding(
                      padding: const EdgeInsets.only(top: 16),
                      child: Card(
                        child: ListTile(
                          leading: const CircleAvatar(
                            backgroundColor: Color(0xFFCCFBF1),
                            child: Icon(Icons.event, color: Color(0xFF0F766E)),
                          ),
                          title: Text(
                            'Agenda Terdekat: ${ev['title'] ?? '-'}',
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 13,
                            ),
                          ),
                          subtitle: Text(
                            'Lokasi: ${ev['location'] ?? 'Balai RT'}',
                            style: const TextStyle(fontSize: 12),
                          ),
                        ),
                      ),
                    );
                  },
                ) ??
                const SizedBox.shrink(),
          ],
        ),
      ),
    );
  }
}

class _StatPill extends StatelessWidget {
  const _StatPill({required this.label, required this.value});

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.12),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: const TextStyle(color: Colors.white70, fontSize: 10),
          ),
          const SizedBox(height: 2),
          Text(
            value,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(
              color: Colors.white,
              fontWeight: FontWeight.w800,
              fontSize: 13,
            ),
          ),
        ],
      ),
    );
  }
}

class _MenuTile extends StatelessWidget {
  const _MenuTile({
    required this.icon,
    required this.color,
    required this.title,
    required this.subtitle,
    required this.onTap,
  });

  final IconData icon;
  final Color color;
  final String title;
  final String subtitle;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Theme.of(context).colorScheme.surfaceContainerLow,
      borderRadius: BorderRadius.circular(18),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(18),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Container(
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: color, size: 22),
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontWeight: FontWeight.w700,
                      fontSize: 14,
                    ),
                  ),
                  Text(
                    subtitle,
                    style: TextStyle(
                      fontSize: 12,
                      color: Theme.of(context).colorScheme.onSurfaceVariant,
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}
