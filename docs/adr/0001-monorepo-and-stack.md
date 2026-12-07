# ADR-0001: Struktur Monorepo dan Pemilihan Stack Teknologi

- **Status:** Accepted
- **Tanggal:** 2026-12-07

## Konteks
RT Pro membutuhkan REST API bisnis, panel web admin untuk pengurus RT/RW & Super Admin, engine performa tinggi untuk PDF/ekspor/notifikasi/image, serta aplikasi mobile Android/iOS.

## Keputusan
1. **Monorepo** (`backend/`, `engine/`, `mobile/`, `infra/`, `docs/`) dengan trunk-based development, PR review, Conventional Commits, dan semantic versioning.
2. **Backend (`backend/`):** PHP 8.3+, Laravel 11/12, Filament 3, Sanctum, Spatie Permission/Activitylog/MediaLibrary, Laravel Horizon, Pest. Code style: Laravel Pint + Larastan level 6.
3. **Engine (`engine/`):** Rust (edition 2021), Cargo workspace (`api`, `worker`, `pdf`, `notify`, `common`) dengan Axum, Tokio, SQLx, Typst (`pdf`), `rust_xlsxwriter`. Code style: `cargo fmt` + `cargo clippy -- -D warnings`.
4. **Mobile (`mobile/`):** Flutter stable (Dart 3.x), Clean Architecture feature-first, Riverpod, `go_router`, `dio`, `freezed`, `drift`/`isar`. Code style: `dart format` + `flutter_lints`.
5. **Infrastruktur Data:** PostgreSQL 16 (utama), Redis 7 (cache, queue, stream, session), MinIO/S3 (object storage).

## Konsekuensi
- Kontrak antar service (OpenAPI + skema internal HMAC/Redis Stream) terjaga dalam satu repositori.
- CI/CD dapat memvalidasi seluruh komponen secara terpadu pada setiap PR.
