import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/network/api_client.dart';

class VerifyLetterScreen extends ConsumerStatefulWidget {
  const VerifyLetterScreen({super.key});

  @override
  ConsumerState<VerifyLetterScreen> createState() => _VerifyLetterScreenState();
}

class _VerifyLetterScreenState extends ConsumerState<VerifyLetterScreen> {
  final _tokenController = TextEditingController();
  bool _loading = false;
  Map<String, dynamic>? _result;
  String? _error;

  @override
  void dispose() {
    _tokenController.dispose();
    super.dispose();
  }

  Future<void> _verify() async {
    final token = _tokenController.text.trim();
    if (token.isEmpty) return;

    setState(() {
      _loading = true;
      _error = null;
      _result = null;
    });

    try {
      final config = ref.read(appConfigProvider);
      final rootBase = config.apiBaseUrl.replaceFirst(RegExp(r'/api/v1$'), '');
      final dio = Dio();
      final res = await dio.get<Map<String, dynamic>>(
        '$rootBase/api/verify/$token',
      );
      setState(() => _result = res.data?['data'] as Map<String, dynamic>?);
    } on DioException catch (e) {
      setState(() {
        _error =
            (e.response?.data as Map<String, dynamic>?)?['message']
                as String? ??
            'Dokumen tidak ditemukan atau tidak valid.';
      });
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Verifikasi Keaslian Surat')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            TextField(
              controller: _tokenController,
              decoration: const InputDecoration(
                labelText: 'Token Verifikasi Surat',
                hintText: 'Tempel token dari QR / surat',
              ),
            ),
            const SizedBox(height: 12),
            FilledButton(
              onPressed: _loading ? null : _verify,
              child: _loading
                  ? const SizedBox(
                      height: 18,
                      width: 18,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Text('Cek Keaslian'),
            ),
            const SizedBox(height: 24),
            if (_error != null)
              Card(
                color: Theme.of(context).colorScheme.errorContainer,
                child: ListTile(
                  leading: const Icon(Icons.error_outline),
                  title: Text(_error!),
                ),
              ),
            if (_result != null)
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Row(
                        children: [
                          Icon(Icons.verified, color: Colors.green),
                          SizedBox(width: 8),
                          Text(
                            'Dokumen Sah & Terverifikasi',
                            style: TextStyle(fontWeight: FontWeight.bold),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Text('Nomor: ${_result!['number'] ?? '-'}'),
                      Text('Jenis: ${_result!['type'] ?? '-'}'),
                      Text('Nama: ${_result!['resident_name'] ?? '-'}'),
                      Text('Penerbit: ${_result!['tenant_name'] ?? '-'}'),
                    ],
                  ),
                ),
              ),
          ],
        ),
      ),
    );
  }
}
