# ADR-0003: Komunikasi Laravel ↔ Rust `rt-engine`

- **Status:** Accepted
- **Tanggal:** 2026-12-07

## Konteks
Laravel menangani API publik dan logika bisnis, sementara Rust `rt-engine` menangani render PDF surat + QR, ekspor massal, worker notifikasi (FCM/WA/SMTP), pemrosesan gambar, dan penerima webhook payment gateway.

## Keputusan
1. **Sinkron (Laravel → Rust):** HTTP internal dengan header autentikasi **HMAC-SHA256** + `X-Timestamp` (toleransi ±5 menit) + `X-Nonce` (anti-replay di Redis).
2. **Asinkron (Job berat & notifikasi):** Melalui **Redis Stream** (`notifications`, `exports`, `imports`) menggunakan consumer group, acknowledgment, dan dead-letter handling.
3. **Webhook Payment Gateway:** Diterima langsung oleh Rust `rt-engine` (`/webhooks/midtrans|xendit`), diverifikasi signature-nya, disimpan idempotent, lalu diteruskan ke Laravel (`POST /api/v1/webhooks/payment` + HMAC) dengan retry.

## Konsekuensi
- Deployment tetap sederhana tanpa kompleksitas gRPC/protobuf codegen lintas PHP–Rust.
- Keamanan komunikasi internal tetap terjamin meski berjalan di jaringan container/VPC.
