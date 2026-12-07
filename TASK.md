# TASK.md — Aplikasi Administrasi RT/RW "RT Pro"

Stack: **Laravel (API + Web Admin)** · **Rust (RT Engine service)** · **Flutter (Mobile Android/iOS)**
Target: produk siap jual (SaaS multi-RT + paket white-label).

Legenda: `[ ]` belum · `[~]` berjalan · `[x]` selesai · **P0** wajib MVP · **P1** penting · **P2** nilai tambah
Estimasi: S (≤0,5 hari) · M (1 hari) · L (2–3 hari) · XL (4–5 hari)

---

## 0. RINGKASAN PRODUK

### 0.1 Tujuan
Digitalisasi administrasi tingkat RT/RW: data warga, surat pengantar, iuran & kas, pengumuman, agenda, pengaduan, tamu, ronda, dan laporan.

### 0.2 Peran
| Peran | Platform | Hak utama |
|---|---|---|
| Super Admin (pemilik produk) | Web | Kelola tenant, paket langganan, billing, audit global |
| Ketua RW | Web + Mobile | Lihat semua RT di bawahnya, laporan agregat |
| Ketua RT | Web + Mobile | Approve surat, kelola semua data RT |
| Sekretaris | Web + Mobile | Data warga, surat, agenda |
| Bendahara | Web + Mobile | Iuran, kas, laporan keuangan |
| Petugas Keamanan | Mobile | Tamu, jadwal ronda, pengaduan keamanan |
| Warga | Mobile (+ web ringan) | Profil, ajukan surat, bayar iuran, pengaduan, info |

### 0.3 Pembagian tanggung jawab teknologi
| Komponen | Tanggung jawab |
|---|---|
| **Laravel** | REST API utama, auth, RBAC, multi-tenant, bisnis logic, web admin (Filament), queue, scheduler, billing langganan |
| **Rust (Axum)** | `rt-engine`: generator PDF surat + QR tanda tangan digital, ekspor laporan (XLSX/PDF) massal, worker notifikasi (WhatsApp/FCM/email) dengan antrean & retry, verifikasi dokumen publik, webhook payment handler (verifikasi signature), image processing (kompres foto pengaduan/KTP) |
| **Flutter** | Aplikasi mobile warga & pengurus, offline-first cache, push notification, scan QR verifikasi surat. Opsional: `flutter_rust_bridge` untuk enkripsi lokal & verifikasi QR offline |

### 0.4 Arsitektur
```
Flutter App ──HTTPS──► Nginx ──► Laravel API ──► MySQL/PostgreSQL
Web Admin (Filament) ─┘              │  ├──► Redis (cache, queue, session)
                                     │  └──► S3/MinIO (file)
                                     └─gRPC/HTTP(internal, HMAC)─► Rust rt-engine ──► WA Gateway / FCM / SMTP
Payment Gateway (Midtrans/Xendit) ──webhook──► rt-engine ──► Laravel (internal API)
```
Keputusan: komunikasi Laravel → Rust via **HTTP internal + HMAC-SHA256 + timestamp** (sederhana, mudah di-deploy). Job berat dikirim lewat **Redis Stream** agar Rust memproses secara asinkron.

---

## 1. KEPUTUSAN TEKNIS & STANDAR (kerjakan lebih dulu)

- [x] **1.1 (P0, S)** Tetapkan versi: PHP 8.3+, Laravel 11/12, Filament 3, Rust stable (edition 2021), Axum, Tokio, SQLx, Flutter stable terbaru, Dart 3.x
- [x] **1.2 (P0, S)** Database: PostgreSQL 16 (disarankan) atau MySQL 8; Redis 7; MinIO/S3
- [x] **1.3 (P0, M)** Strategi multi-tenant: **single database, kolom `tenant_id`** (+ global scope Laravel & row filter di Rust). Tenant = satu RT atau satu RW (punya banyak RT)
- [x] **1.4 (P0, S)** Konvensi API: REST JSON, prefix `/api/v1`, format respons seragam:
  ```json
  { "success": true, "message": "OK", "data": {}, "meta": {}, "errors": null }
  ```
- [x] **1.5 (P0, S)** Konvensi: UUID v7 untuk primary key publik, timestamp UTC (tampil WIB), soft delete pada data penting
- [x] **1.6 (P0, S)** Git: monorepo `rt-pro/` dengan trunk-based + PR wajib review, Conventional Commits, semantic versioning
- [x] **1.7 (P0, S)** Code style: Laravel Pint + Larastan level 6; `cargo fmt` + `clippy -D warnings`; `dart format` + `flutter_lints`
- [x] **1.8 (P1, S)** Dokumen ADR (Architecture Decision Record) di `docs/adr/`

### Struktur monorepo
```
rt-pro/
├─ backend/            # Laravel
├─ engine/             # Rust workspace (crates: api, worker, pdf, notify, common)
├─ mobile/             # Flutter
├─ infra/              # docker, nginx, k8s/compose, terraform (opsional)
├─ docs/               # ADR, API (OpenAPI), panduan user, SOP
├─ .github/workflows/  # CI/CD
└─ TASK.md
```

---

## 2. FASE 1 — FONDASI & INFRASTRUKTUR

### 2.1 Repo & Dev Environment
- [x] **(P0, S)** Inisialisasi monorepo, `.editorconfig`, `.gitignore`, `CODEOWNERS`, template PR/issue
- [x] **(P0, M)** `docker-compose.yml` dev: app (php-fpm), nginx, postgres, redis, minio, mailpit, engine (cargo-watch)
- [x] **(P0, S)** `Makefile` / `justfile`: `up`, `down`, `migrate`, `seed`, `test`, `lint`, `fmt`
- [x] **(P0, S)** File `.env.example` untuk semua service + dokumentasi tiap variabel
- [ ] **(P1, S)** Pre-commit hooks (pint, clippy, dart analyze)

### 2.2 CI/CD
- [x] **(P0, M)** GitHub Actions: lint + test Laravel (matrix PHP), Rust (`cargo test`, `clippy`, `audit`), Flutter (`analyze`, `test`)
- [x] **(P0, M)** Build & push Docker image (backend, engine) ke registry
- [x] **(P1, M)** Pipeline deploy staging otomatis (merge ke `main`), production manual approval
- [ ] **(P1, M)** Pipeline build Flutter: APK/AAB (Android) + IPA (iOS via Codemagic/Fastlane)
- [x] **(P1, S)** Dependabot/Renovate + `composer audit`, `cargo audit`, `flutter pub outdated`

---

## 3. FASE 2 — BACKEND LARAVEL (CORE)

### 3.1 Bootstrap
- [x] **(P0, S)** Install Laravel, Sanctum, Spatie Permission, Spatie Activitylog, Spatie MediaLibrary, Filament, Scribe/Scramble (OpenAPI), Laravel Horizon, Pest
- [x] **(P0, M)** Struktur: `app/Domain/{Tenant,Resident,Letter,Finance,Announcement,Event,Complaint,Guest,Patrol,Billing}` (Actions, DTO, Models, Policies)
- [x] **(P0, S)** Base: `ApiResponse` trait, exception handler JSON, `FormRequest` standar, rate limiter per user/IP
- [x] **(P0, S)** Locale `id` default, timezone `Asia/Jakarta`, format rupiah helper

### 3.2 Multi-tenant
- [x] **(P0, M)** Tabel `tenants` (id, nama, tipe RT/RW, kode unik, alamat, kelurahan, kecamatan, kota, provinsi, kode_pos, logo, status, plan_id, trial_ends_at)
- [x] **(P0, M)** Trait `BelongsToTenant` + global scope + auto-fill `tenant_id`
- [x] **(P0, M)** Resolusi tenant dari token user (bukan header yang bisa dipalsukan)
- [x] **(P0, M)** Test isolasi: user tenant A tidak bisa membaca/menulis data tenant B (wajib otomatis di CI)
- [ ] **(P1, M)** Hierarki RW → RT (`parent_tenant_id`), laporan agregat RW

### 3.3 Autentikasi & Otorisasi
- [ ] **(P0, L)** Registrasi warga: input kode RT → status `pending` → approve pengurus
- [ ] **(P0, M)** Login (email/no HP + password), logout, token Sanctum per device (`device_name`)
- [ ] **(P0, M)** OTP WhatsApp/SMS untuk verifikasi no HP & reset password (via Rust notify)
- [ ] **(P0, M)** RBAC dengan Spatie: roles + permissions granular (mis. `letter.approve`, `finance.write`)
- [ ] **(P0, M)** Policy per model, test per role (matrix permission)
- [ ] **(P1, M)** Login biometrik di mobile (token disimpan secure storage)
- [ ] **(P1, M)** Manajemen sesi/perangkat: daftar device, revoke
- [ ] **(P1, S)** Throttle login + lockout, audit login gagal
- [ ] **(P2, M)** 2FA TOTP untuk pengurus

### 3.4 Modul Data Warga
- [ ] **(P0, M)** Migrasi: `households` (KK), `residents`, `resident_documents`, `resident_mutations`
  - `residents`: nik (terenkripsi + hash untuk pencarian), nama, tempat/tgl lahir, jk, agama, status kawin, pekerjaan, pendidikan, gol. darah, status hubungan keluarga, status tinggal (tetap/kontrak/kos), no HP, email, foto, disabilitas, kewarganegaraan
- [ ] **(P0, M)** Enkripsi NIK/No KK (`encrypted` cast) + kolom `nik_hash` (HMAC) untuk unique & search
- [ ] **(P0, M)** CRUD KK + anggota, validasi NIK 16 digit, cek duplikat
- [ ] **(P0, M)** Mutasi: datang, pindah, lahir, meninggal (ubah status, riwayat, dampak ke KK)
- [ ] **(P0, M)** Import massal Excel/CSV (template, validasi baris, laporan error, rollback transaksi) — diproses Rust engine untuk file besar
- [ ] **(P0, S)** Export data warga (XLSX/PDF) via engine
- [ ] **(P1, M)** Pencarian & filter (nama, NIK, RT, usia, status), pagination cursor
- [ ] **(P1, M)** Upload dokumen (KTP/KK/akta) → MinIO, private bucket, signed URL pendek
- [ ] **(P1, S)** Statistik demografi (usia, jk, pekerjaan, status tinggal)
- [ ] **(P2, M)** Verifikasi data oleh warga (warga edit → pengurus approve)

### 3.5 Modul Surat Pengantar
- [ ] **(P0, M)** Migrasi: `letter_types`, `letter_templates`, `letter_requests`, `letter_approvals`, `letter_numbers`
- [ ] **(P0, M)** Jenis bawaan (seed): Domisili, SKTM, Pengantar KTP/KK, SKCK, Pindah/Datang, Keterangan Usaha, Kematian, Kelahiran, Izin Keramaian, Surat Umum
- [ ] **(P0, M)** Template berbasis variabel `{{nama}}`, `{{nik}}`, `{{alamat}}`, `{{keperluan}}`, editor template di web admin
- [ ] **(P0, M)** Penomoran otomatis per tenant/tahun/jenis, format configurable (`{no}/RT.{rt}/RW.{rw}/{bulan_romawi}/{tahun}`), aman dari race condition (lock/sequence)
- [ ] **(P0, L)** Alur: Draft → Diajukan → Diverifikasi sekretaris → Disetujui Ketua RT → Terbit; atau Ditolak (+alasan)
- [ ] **(P0, M)** Panggil Rust `POST /v1/letters/render` → PDF + QR; simpan hasil ke storage, catat hash SHA-256
- [ ] **(P0, M)** Tanda tangan digital pengurus (gambar TTD + stempel RT), disimpan terenkripsi
- [ ] **(P0, M)** Halaman verifikasi publik `/verify/{token}` (cek keaslian surat tanpa login)
- [ ] **(P1, M)** Notifikasi status ke warga (push + WA)
- [ ] **(P1, M)** Riwayat & arsip surat, pencarian, unduh ulang
- [ ] **(P1, M)** Biaya administrasi surat (opsional) terintegrasi modul pembayaran
- [ ] **(P2, M)** Surat batch (mis. undangan ke seluruh warga)

### 3.6 Modul Keuangan RT
- [ ] **(P0, M)** Migrasi: `fee_types`, `fee_schedules`, `invoices`, `payments`, `cash_accounts`, `cash_transactions`, `budget_plans`
- [ ] **(P0, M)** Jenis iuran (kebersihan, keamanan, sosial, kas, khusus) — nominal per KK/jiwa/golongan
- [ ] **(P0, L)** Generator tagihan bulanan otomatis (scheduler) + idempotent (tidak dobel)
- [ ] **(P0, M)** Pencatatan pembayaran manual (tunai/transfer) oleh bendahara + bukti upload
- [ ] **(P0, L)** Pembayaran online (Midtrans/Xendit: VA, QRIS, e-wallet), webhook diterima Rust → diteruskan ke Laravel
- [ ] **(P0, M)** Buku kas: pemasukan/pengeluaran, kategori, lampiran nota, saldo berjalan
- [ ] **(P0, M)** Laporan: kas bulanan/tahunan, tunggakan per warga, rekap iuran — ekspor PDF/XLSX via engine
- [ ] **(P0, M)** Transaksi immutable: koreksi lewat jurnal pembalik, bukan edit/hapus (audit trail)
- [ ] **(P1, M)** Pengingat tunggakan otomatis (H-3, H+1, H+7) lewat notify
- [ ] **(P1, M)** Transparansi: laporan kas publik untuk warga (ringkasan, tanpa data pribadi)
- [ ] **(P1, M)** Anggaran (RAB) vs realisasi
- [ ] **(P2, M)** Rekonsiliasi pembayaran gateway vs bank

### 3.7 Modul Pengumuman & Agenda
- [ ] **(P0, M)** `announcements` (judul, isi, lampiran, target: semua/RT/kelompok, jadwal terbit, pin)
- [ ] **(P0, M)** Broadcast → push (FCM) + WhatsApp (opsional) via queue ke Rust notify
- [ ] **(P0, M)** `events` (rapat, kerja bakti, arisan), RSVP, absensi (QR/manual), notulen
- [ ] **(P1, S)** Pengingat agenda H-1 & H-1 jam
- [ ] **(P2, M)** Polling/voting warga

### 3.8 Modul Pengaduan
- [ ] **(P0, M)** `complaints` (kategori, deskripsi, foto, lokasi, prioritas, status: baru/diproses/selesai/ditolak)
- [ ] **(P0, M)** Komentar/tanggapan, timeline status, penugasan ke pengurus
- [ ] **(P1, M)** Kompres foto via engine (resize + EXIF strip)
- [ ] **(P1, S)** Notifikasi perubahan status

### 3.9 Modul Tamu, Ronda & Keamanan
- [ ] **(P1, M)** Pencatatan tamu menginap (>24 jam, wajib lapor), data identitas, tujuan, durasi, auto-reminder habis masa
- [ ] **(P1, M)** Undangan tamu QR (warga buat, satpam scan)
- [ ] **(P1, M)** Jadwal ronda (generator giliran adil), tukar jadwal, absensi ronda, denda ronda → tagihan
- [ ] **(P2, M)** Tombol darurat (SOS) → notifikasi ke pengurus/keamanan

### 3.10 Modul Lain
- [ ] **(P1, M)** Dokumen & arsip RT (AD/ART, peraturan, notulen) dengan kategori
- [ ] **(P2, M)** Data aset/inventaris RT (kursi, tenda, sound) + peminjaman
- [ ] **(P2, M)** UMKM warga (katalog sederhana)
- [ ] **(P2, M)** Data kendaraan warga

### 3.11 Sistem
- [ ] **(P0, M)** Audit log semua aksi sensitif (siapa, apa, kapan, IP, before/after)
- [ ] **(P0, M)** Pengaturan tenant (logo, kop surat, format nomor, jam operasional, rekening)
- [ ] **(P0, M)** Soft delete + retensi + fitur hapus akun/data (hak pengguna, UU PDP)
- [x] **(P0, S)** Seeder demo (1 RW, 3 RT, 100 warga fiktif, transaksi contoh)
- [ ] **(P1, M)** Backup terjadwal DB + file (spatie/laravel-backup → S3), uji restore
- [x] **(P1, S)** Health check `/up`, `/health/deep` (DB, Redis, engine, storage)

### 3.12 Web Admin (Filament)
- [ ] **(P0, L)** Panel per peran, menu sesuai permission
- [ ] **(P0, L)** Dashboard: jumlah warga/KK, surat pending, tunggakan, kas bulan ini, pengaduan terbuka (widget + grafik)
- [ ] **(P0, L)** Resource Filament untuk semua modul di atas (tabel, filter, bulk action, export)
- [ ] **(P0, M)** Panel Super Admin: tenant, paket, langganan, invoice, impersonate (dengan audit)
- [ ] **(P1, M)** Tema/branding per tenant, mode gelap, responsive
- [ ] **(P1, M)** Onboarding wizard tenant baru (profil → TTD → jenis iuran → import warga)

### 3.13 API v1 (ringkasan endpoint)
```
POST   /api/v1/auth/register | login | logout | otp/send | otp/verify | password/forgot | password/reset
GET    /api/v1/me            PUT /api/v1/me   PUT /api/v1/me/password   POST /api/v1/me/device-token
GET    /api/v1/households    POST/PUT/DELETE  | GET /households/{id}/members
GET    /api/v1/residents     POST/PUT/DELETE  | POST /residents/import | GET /residents/export
POST   /api/v1/residents/{id}/mutations
GET    /api/v1/letter-types  GET/POST /letters  GET /letters/{id}  POST /letters/{id}/submit|verify|approve|reject
GET    /api/v1/letters/{id}/download
GET    /api/v1/invoices      GET /invoices/{id}  POST /invoices/{id}/pay  GET /payments
GET/POST /api/v1/cash-transactions   GET /reports/cash|arrears|fees  (exportable)
GET/POST /api/v1/announcements       GET/POST /events  POST /events/{id}/rsvp|attend
GET/POST /api/v1/complaints          POST /complaints/{id}/comments|status
GET/POST /api/v1/guests              GET/POST /patrol-schedules  POST /patrol-schedules/{id}/swap
POST   /api/v1/webhooks/payment      (internal dari engine, HMAC)
GET    /verify/{token}               (publik, rate-limited)
```
- [ ] **(P0, M)** Dokumentasi OpenAPI otomatis (Scramble/Scribe) + publish ke `docs/`
- [ ] **(P0, M)** API Resource & pagination konsisten, filter/sort whitelist
- [ ] **(P1, S)** Versioning & deprecation header

---

## 4. FASE 3 — RUST `rt-engine`

### 4.1 Setup
- [x] **(P0, M)** Cargo workspace: `api` (Axum), `worker`, `pdf`, `notify`, `common` (config, error, hmac, tracing)
- [x] **(P0, S)** Konfigurasi via env (`envy`/`config`), logging terstruktur (`tracing` + JSON), metrics (Prometheus `/metrics`)
- [x] **(P0, M)** Middleware: HMAC auth internal (timestamp ±5 menit, anti-replay nonce di Redis), request-id, timeout, limit body
- [x] **(P0, S)** Error handling `thiserror` + `anyhow`, respons error seragam
- [x] **(P0, M)** Dockerfile multi-stage (distroless/alpine), image < 50 MB, non-root user
- [x] **(P0, S)** Endpoint `/healthz`, `/readyz`

### 4.2 Generator PDF Surat
- [ ] **(P0, L)** Render template (HTML/Typst) → PDF; pilihan: `typst` library atau `headless chrome` terisolasi. Rekomendasi: **Typst** (cepat, deterministik, tanpa browser)
- [ ] **(P0, M)** Kop surat tenant (logo, alamat), margin A4, font embedded (Times/Arial setara)
- [ ] **(P0, M)** Generate QR (`qrcode`/`fast_qr`) berisi URL verifikasi + token; embed TTD & stempel
- [ ] **(P0, M)** Hitung SHA-256 PDF, kembalikan ke Laravel; opsional tanda tangan **Ed25519** pada hash
- [ ] **(P0, M)** Endpoint `POST /v1/letters/render` (sync untuk 1 surat) + job async untuk batch
- [ ] **(P0, M)** Unit test snapshot PDF (hash teks) & benchmark (target < 300 ms/surat)
- [ ] **(P1, M)** Watermark "DRAFT"/"DIBATALKAN"

### 4.3 Laporan & Ekspor
- [ ] **(P0, L)** Ekspor XLSX (`rust_xlsxwriter`) streaming untuk >50 rb baris
- [ ] **(P0, M)** Laporan keuangan PDF (tabel, total, tanda tangan bendahara & ketua)
- [ ] **(P0, L)** Import Excel/CSV (`calamine`/`csv`) → validasi per baris (NIK, tanggal, enum) → laporan error JSON; hasil valid dikirim batch ke Laravel
- [ ] **(P1, M)** Pelaporan progres job (`GET /v1/jobs/{id}`), upload hasil ke S3 (`aws-sdk-s3`)

### 4.4 Notifikasi
- [ ] **(P0, M)** Konsumsi Redis Stream `notifications` (consumer group, ack, dead-letter)
- [ ] **(P0, L)** Channel: **FCM v1** (HTTP), **WhatsApp gateway** (Fonnte/Wablas/WhatsApp Cloud API — abstraksi `trait Channel`), **SMTP** (`lettre`)
- [ ] **(P0, M)** Retry exponential backoff + jitter, idempotency key, status delivery dilaporkan balik ke Laravel
- [ ] **(P0, M)** Rate limit per channel/tenant, template pesan dengan variabel
- [ ] **(P1, M)** Jadwal kirim (delayed message), bundling, quiet hours (21.00–06.00)
- [ ] **(P1, S)** Bersihkan token FCM invalid otomatis

### 4.5 Webhook Pembayaran
- [ ] **(P0, M)** Endpoint publik `/webhooks/midtrans|xendit`: verifikasi signature, idempotent, simpan raw event (tabel/Redis)
- [ ] **(P0, M)** Teruskan ke Laravel (`POST /api/v1/webhooks/payment` + HMAC) dengan retry sampai sukses
- [ ] **(P0, S)** Test dengan payload sandbox + replay attack

### 4.6 Image Processing
- [ ] **(P1, M)** Kompres/resize foto (`image`/`fast_image_resize`), konversi WebP, strip EXIF, batas ukuran
- [ ] **(P1, M)** Validasi magic bytes (bukan hanya ekstensi), tolak file berbahaya
- [ ] **(P2, M)** Blur otomatis plat nomor/wajah (opsional)

### 4.7 Kualitas
- [ ] **(P0, M)** Test: unit + integrasi (`testcontainers` Redis), coverage ≥ 70%
- [ ] **(P0, S)** `cargo audit`, `cargo deny` di CI
- [ ] **(P1, M)** Load test (k6/oha): 200 rps render surat tanpa error
- [ ] **(P1, S)** Graceful shutdown (selesaikan job berjalan)

---

## 5. FASE 4 — FLUTTER MOBILE

### 5.1 Setup & Arsitektur
- [ ] **(P0, M)** Proyek Flutter, flavor `dev` / `staging` / `prod` (app id, icon, API URL berbeda)
- [ ] **(P0, M)** Arsitektur: **Clean Architecture + feature-first** (`features/<nama>/{data,domain,presentation}`)
- [ ] **(P0, S)** State management: **Riverpod** (+ `riverpod_generator`); routing: **go_router**; DI via Riverpod
- [ ] **(P0, M)** Network: `dio` + interceptor (token, refresh, retry, logging, error mapping), `freezed` + `json_serializable`
- [ ] **(P0, M)** Storage: `flutter_secure_storage` (token), `drift`/`isar` (cache offline)
- [ ] **(P0, M)** Design system: tema (warna, tipografi, spacing), komponen (button, input, card, empty/error/loading state), dark mode
- [ ] **(P0, S)** Lokalisasi `id` (+ siap `en`), format tanggal/rupiah
- [ ] **(P0, S)** Error reporting: Sentry/Crashlytics; analytics event dasar

### 5.2 Fitur — Autentikasi & Profil
- [ ] **(P0, M)** Splash, onboarding, login, registrasi (input kode RT), OTP, lupa password
- [ ] **(P0, M)** Profil & edit data, ganti password, kelola KK/anggota keluarga
- [ ] **(P1, M)** Biometrik (`local_auth`), auto-logout idle, deteksi root/jailbreak (opsional)
- [ ] **(P0, M)** Registrasi device token FCM, handling foreground/background/terminated

### 5.3 Fitur Warga
- [ ] **(P0, M)** Beranda: ringkasan tagihan, pengumuman terbaru, agenda terdekat, pintasan
- [ ] **(P0, L)** Surat: pilih jenis → form dinamis → ajukan → lacak status → unduh/bagikan PDF
- [ ] **(P0, L)** Iuran: daftar tagihan, detail, bayar (WebView/SDK gateway: VA, QRIS, e-wallet), riwayat, bukti
- [ ] **(P0, M)** Pengumuman & agenda: list, detail, RSVP, tambah ke kalender
- [ ] **(P0, L)** Pengaduan: buat (foto kamera/galeri, lokasi), daftar, timeline, komentar
- [ ] **(P1, M)** Tamu: lapor tamu menginap, buat QR undangan tamu
- [ ] **(P1, M)** Jadwal ronda: lihat, tukar giliran, absensi
- [ ] **(P1, M)** Transparansi kas: ringkasan pemasukan/pengeluaran
- [ ] **(P1, M)** Dokumen RT (unduh)
- [ ] **(P1, M)** Scan QR verifikasi surat (`mobile_scanner`)
- [ ] **(P2, M)** SOS darurat, UMKM warga, voting

### 5.4 Fitur Pengurus
- [ ] **(P0, L)** Approval surat: daftar antrean, lihat detail & data pemohon, setujui/tolak (+alasan), TTD digital
- [ ] **(P0, L)** Bendahara: catat pembayaran/kas, foto nota, lihat tunggakan, kirim pengingat
- [ ] **(P0, M)** Data warga: cari, lihat, tambah/ubah ringkas, mutasi
- [ ] **(P0, M)** Kelola pengumuman & agenda, absensi QR
- [ ] **(P0, M)** Tangani pengaduan (ubah status, tanggapi)
- [ ] **(P1, M)** Dashboard mini pengurus (statistik)
- [ ] **(P1, M)** Mode keamanan: scan QR tamu, catat tamu, absensi ronda

### 5.5 Offline & Performa
- [ ] **(P1, L)** Offline-first: cache list utama, antrean aksi (buat pengaduan/RSVP saat offline → sinkron otomatis)
- [ ] **(P1, M)** Pagination infinite scroll, skeleton loading, gambar cache (`cached_network_image`)
- [ ] **(P1, M)** Kompres gambar sebelum upload, upload resumable
- [ ] **(P2, L)** `flutter_rust_bridge`: enkripsi cache lokal & verifikasi tanda tangan QR surat secara offline (kunci publik tenant)

### 5.6 Kualitas & Rilis
- [ ] **(P0, L)** Test: unit (usecase, repository), widget (halaman utama), integration test alur kritis (login → ajukan surat → bayar)
- [ ] **(P0, M)** Aksesibilitas: ukuran font dinamis, kontras, semantic label, target sentuh ≥ 48dp
- [ ] **(P0, M)** Optimasi: ukuran APK (split-per-abi, obfuscate, tree-shake), startup < 2 dtk di device menengah
- [ ] **(P0, M)** Android: signing keystore (simpan aman), ProGuard/R8, izin minimum
- [ ] **(P1, M)** iOS: provisioning, push (APNs), App Privacy label
- [ ] **(P0, M)** Aset store: icon adaptif, splash, screenshot (ponsel + tablet), deskripsi ID, kebijakan privasi URL
- [ ] **(P1, S)** In-app update (`in_app_update`) + remote config versi minimum (force update)

---

## 6. FASE 5 — SKEMA DATABASE INTI

```
tenants(id, parent_id?, type, code, name, address, logo, plan_id, status, trial_ends_at, settings jsonb)
users(id, tenant_id, resident_id?, name, email?, phone, password, phone_verified_at, status, last_login_at)
roles / permissions / model_has_roles (Spatie)
households(id, tenant_id, kk_number_enc, kk_hash, address, rt, rw, status)
residents(id, tenant_id, household_id, nik_enc, nik_hash, name, birth_place, birth_date, gender, religion,
          marital_status, occupation, education, blood_type, relation, residence_status, phone, photo, is_active)
resident_mutations(id, tenant_id, resident_id, type, date, notes, created_by)
letter_types(id, tenant_id?, code, name, fields jsonb, template_id, fee, requires_approval)
letter_templates(id, tenant_id, name, body, version)
letter_requests(id, tenant_id, number, type_id, resident_id, data jsonb, status, pdf_path, pdf_sha256,
                verify_token, signed_by, issued_at, rejected_reason)
letter_approvals(id, request_id, actor_id, action, note, at)
fee_types(id, tenant_id, name, amount, basis, period, active)
invoices(id, tenant_id, household_id, fee_type_id, period, amount, due_date, status, paid_at)
payments(id, tenant_id, invoice_id, method, gateway_ref, amount, status, raw jsonb, proof_path, recorded_by)
cash_transactions(id, tenant_id, account_id, type, category, amount, date, description, attachment, reversal_of?)
announcements, events, event_attendances, complaints, complaint_comments,
guests, patrol_schedules, patrol_attendances, documents, assets
notifications_log(id, tenant_id, user_id, channel, template, status, provider_ref, error, sent_at)
audit_logs(id, tenant_id, user_id, action, subject_type, subject_id, old jsonb, new jsonb, ip, ua, at)
plans(id, name, price, limits jsonb) ; subscriptions(id, tenant_id, plan_id, status, period_start, period_end)
```
- [ ] **(P0, M)** Index: `(tenant_id, …)` di semua tabel besar, unique parsial, FK + `ON DELETE` yang jelas
- [x] **(P0, S)** ERD (dbdiagram/Mermaid) disimpan di `docs/erd.md`
- [ ] **(P1, S)** Strategi arsip data lama & partisi `audit_logs`/`notifications_log`

---

## 7. FASE 6 — KEAMANAN & KEPATUHAN (UU PDP)

- [ ] **(P0, M)** HTTPS wajib + HSTS, CORS ketat, header keamanan (CSP, X-Frame-Options, dsb.)
- [ ] **(P0, M)** Validasi input di semua layer; proteksi SQLi/XSS/CSRF/Mass assignment/IDOR (policy di setiap endpoint)
- [ ] **(P0, M)** Enkripsi data sensitif (NIK, KK) at-rest di aplikasi + enkripsi disk/DB + TLS ke semua service
- [ ] **(P0, M)** Manajemen secret (env terenkripsi / Vault / Docker secrets), rotasi kunci HMAC & Ed25519
- [ ] **(P0, M)** Rate limiting & proteksi brute force; CAPTCHA pada registrasi publik
- [ ] **(P0, M)** Upload aman: whitelist MIME, scan magic bytes, simpan di luar webroot, antivirus (ClamAV) opsional
- [ ] **(P0, M)** Dokumen legal: Kebijakan Privasi, Syarat & Ketentuan, persetujuan eksplisit pengumpulan data, DPA untuk tenant
- [ ] **(P0, M)** Hak subjek data: ekspor data pribadi, koreksi, hapus akun (anonimisasi)
- [ ] **(P1, M)** Penetration test dasar (OWASP Top 10, ZAP scan di CI), OWASP MASVS checklist untuk mobile
- [ ] **(P1, M)** Pencatatan akses data sensitif (siapa melihat NIK) + masking default di UI (`3501********0001`)
- [ ] **(P1, S)** Prosedur insiden kebocoran data (SOP + template notifikasi)

---

## 8. FASE 7 — TESTING & QA

- [ ] **(P0, L)** Laravel (Pest): unit + feature test, coverage ≥ 75%, wajib untuk: auth, tenant isolation, surat, iuran, webhook
- [ ] **(P0, M)** Kontrak API: tes OpenAPI vs respons nyata; mock server untuk Flutter
- [ ] **(P0, M)** Test e2e lintas layanan (docker-compose): ajukan surat → approve → PDF dari Rust → unduh
- [ ] **(P0, M)** Test pembayaran sandbox: sukses, gagal, kedaluwarsa, webhook ganda, webhook palsu
- [ ] **(P1, M)** Load test API (k6): 500 user bersamaan, p95 < 500 ms
- [ ] **(P0, M)** UAT dengan 1–2 RT nyata (pilot), catat feedback, perbaiki
- [ ] **(P1, S)** Bug bash + checklist regresi sebelum rilis
- [ ] **(P1, M)** Uji perangkat: Android 8–15, layar kecil/besar, koneksi lambat

---

## 9. FASE 8 — DEVOPS, DEPLOY & OPERASIONAL

- [x] **(P0, M)** Server produksi: VPS 4 vCPU/8 GB awal; Docker Compose + Traefik/Nginx + Let's Encrypt (atau Kubernetes jika skala besar)
- [ ] **(P0, M)** Environment: dev, staging, production terpisah (DB & secret terpisah)
- [ ] **(P0, M)** Supervisor/Horizon untuk queue, scheduler `schedule:work`, `rt-engine` dengan restart policy
- [ ] **(P0, M)** Backup harian + retensi 30 hari + **uji restore bulanan**
- [ ] **(P0, M)** Monitoring: uptime (UptimeRobot/Kuma), log terpusat (Loki/ELK), metrik (Prometheus + Grafana), error (Sentry)
- [ ] **(P0, S)** Alert (Telegram/WhatsApp) untuk: server down, queue menumpuk, error rate tinggi, disk > 80%, webhook gagal
- [ ] **(P1, M)** Zero-downtime deploy (rolling/blue-green), rollback satu perintah
- [ ] **(P1, M)** CDN & cache (Cloudflare), kompresi, cache header
- [x] **(P1, S)** Dokumen runbook: restart service, restore backup, rotasi secret, tangani incident
- [ ] **(P2, L)** Skema HA: replica DB, Redis sentinel, banyak instance engine

---

## 10. FASE 9 — PAKET "SIAP JUAL"

### 10.1 Model Bisnis (pilih satu atau kombinasi)
| Model | Isi | Harga contoh (sesuaikan) |
|---|---|---|
| **SaaS langganan** | Hosting oleh kamu, per RT/RW | Starter / Pro / RW (per bulan/tahun) |
| **Lisensi putus (white-label)** | Source/installer + panduan + setup 1× | Sekali bayar + opsi maintenance tahunan |
| **Setup + training** | Instalasi, import data, pelatihan pengurus | Biaya jasa |

- [ ] **(P0, M)** Tetapkan paket & limit (jumlah warga/KK, fitur, penyimpanan, WA kredit) di tabel `plans`
- [ ] **(P0, L)** Billing langganan: trial 14–30 hari, invoice otomatis, pembayaran gateway, grace period, suspend/aktif kembali
- [ ] **(P0, M)** Pembatasan fitur per paket (feature flag + middleware limit)
- [ ] **(P1, M)** Kupon/promo, referral, perpanjangan otomatis, e-faktur/kuitansi

### 10.2 Aset Penjualan
- [ ] **(P0, L)** Landing page (fitur, harga, FAQ, testimoni, demo, CTA WhatsApp), SEO dasar, pixel iklan
- [ ] **(P0, M)** **Akun demo** publik (data fiktif reset otomatis tiap malam), akun per peran
- [ ] **(P0, M)** Video demo 2–3 menit + screenshot + brosur PDF
- [ ] **(P0, M)** Dokumentasi pengguna: panduan Ketua RT, Bendahara, Warga (PDF + video pendek), FAQ
- [ ] **(P0, M)** Panduan instalasi (untuk model lisensi): requirement server, langkah, troubleshooting, **installer script** satu perintah
- [ ] **(P1, M)** Halaman bantuan in-app + chat support (WhatsApp)
- [ ] **(P1, M)** Materi onboarding: template import warga (Excel), checklist 7 hari pertama

### 10.3 Legal & Administrasi Bisnis
- [ ] **(P0, M)** Lisensi/perjanjian penggunaan, SLA, kebijakan refund, kebijakan privasi, T&C
- [ ] **(P0, S)** Kepemilikan aset: pastikan semua font, ikon, library berlisensi komersial (audit lisensi `composer`, `cargo`, `pub`)
- [ ] **(P1, M)** Kuitansi/faktur penjualan, pencatatan pajak sesuai badan usaha
- [ ] **(P1, S)** Merek: nama produk, domain, akun store (Google Play Console ± $25, Apple Developer ± $99/thn)

### 10.4 Dukungan Purna Jual
- [ ] **(P0, M)** Sistem tiket sederhana (email/WhatsApp), target respons (mis. < 24 jam)
- [ ] **(P1, M)** Changelog & roadmap publik, versi rilis bertahap
- [ ] **(P1, M)** Skema update untuk pembeli lisensi (update patch via panduan / auto-updater)

---

## 11. ROADMAP & MILESTONE

| Milestone | Cakupan | Estimasi (1 dev penuh) |
|---|---|---|
| **M0 Fondasi** | Bagian 1, 2 | 1 minggu |
| **M1 Core API** | 3.1–3.4, Rust setup (4.1) | 3 minggu |
| **M2 Surat + PDF** | 3.5, 4.2, web admin surat | 2 minggu |
| **M3 Keuangan** | 3.6, 4.3, 4.5 | 3 minggu |
| **M4 Komunikasi** | 3.7–3.8, 4.4 | 2 minggu |
| **M5 Mobile MVP** | 5.1–5.4 (P0) | 4–5 minggu (paralel sebagian) |
| **M6 Hardening** | Bagian 7, 8 | 2 minggu |
| **M7 Pilot** | UAT 1–2 RT nyata + perbaikan | 2 minggu |
| **M8 Go-to-market** | Bagian 10 | 2 minggu |

Total realistis: **± 5–6 bulan solo** / **± 3 bulan tim 3 orang** (backend, Rust/devops, Flutter).

### MVP minimum untuk mulai jual (target ±10–12 minggu)
1. Multi-tenant + auth + RBAC
2. Data warga (CRUD + import Excel)
3. Surat online + PDF QR + verifikasi publik
4. Iuran + kas + laporan + pembayaran manual
5. Pengumuman + push notification
6. Aplikasi mobile warga & pengurus (fitur P0)
7. Web admin, landing page, akun demo, dokumentasi

---

## 12. DEFINITION OF DONE (setiap task)

- [ ] Kode lolos lint, static analysis, dan seluruh test di CI
- [ ] Ada test untuk jalur sukses + minimal 2 kasus gagal
- [ ] Policy/otorisasi dan isolasi tenant terverifikasi
- [ ] Tidak ada data sensitif di log
- [ ] Migrasi bisa naik **dan** turun; seeder tetap jalan
- [ ] Dokumentasi API/UI diperbarui, changelog ditulis
- [ ] Sudah dicoba manual di staging (web + mobile bila relevan)
- [ ] Review minimal 1 orang (atau self-review dengan checklist bila solo)

## 13. DEFINITION OF READY RILIS (v1.0)

- [ ] Semua task **P0** selesai & lulus UAT pilot
- [ ] Zero bug kritis/mayor terbuka
- [ ] Backup & restore teruji, monitoring & alert aktif
- [ ] Pen-test dasar lulus; dokumen privasi & T&C terbit
- [ ] Aplikasi tersedia di Play Store (± App Store), versi web live di domain produksi
- [ ] Landing page, demo, dokumentasi, dan kanal support siap
- [ ] Billing/pembayaran produksi sudah dites transaksi nyata kecil

## 14. RISIKO & MITIGASI

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Kebocoran data warga (NIK/KK) | Sangat tinggi | Enkripsi, masking, audit akses, pen-test, SOP insiden |
| Kebocoran antar tenant | Tinggi | Global scope + test isolasi di CI + review kueri |
| Kompleksitas 3 bahasa/stack | Sedang | Batasi peran Rust pada tugas jelas; kontrak API ketat (OpenAPI) |
| Pembayaran ganda/hilang | Tinggi | Idempotency key, webhook retry, rekonsiliasi harian |
| Penolakan Play/App Store | Sedang | Ikuti kebijakan data sensitif, privacy label, akun demo untuk reviewer |
| Pengurus RT gaptek | Tinggi | UI sederhana, onboarding wizard, video panduan, training |
| Biaya WhatsApp gateway | Sedang | Push sebagai default, WA sebagai add-on berbayar/kredit |
| Hak cipta aset/library | Sedang | Audit lisensi, gunakan aset berlisensi komersial |

## 15. CATATAN TAMBAHAN

- Pastikan produk **tidak menyalin** desain, teks, atau kode produk pesaing/referensi; gunakan referensi hanya untuk daftar fitur. Tulis konten, branding, dan UI sendiri.
- Mulai dari MVP, rilis ke pilot, lalu iterasi berdasarkan feedback pengguna nyata sebelum menambah fitur P2.
- Perbarui file ini setiap akhir minggu (tandai `[x]`, tambah temuan baru di bagian "Backlog").

## BACKLOG (isi saat berjalan)

- [ ] …
