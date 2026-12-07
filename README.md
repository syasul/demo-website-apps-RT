# RT Pro — Aplikasi Administrasi RT/RW

Monorepo untuk platform SaaS multi-RT & white-label **RT Pro**.

## Struktur Monorepo

```
rt-pro/
├─ backend/            # Laravel 11/12 (REST API + Filament 3 Web Admin)
├─ engine/             # Rust workspace (Axum rt-engine: PDF, export, notify, webhook, image)
├─ mobile/             # Flutter (Android & iOS)
├─ infra/              # Dockerfiles, Nginx, konfigurasi infrastruktur
├─ docs/               # ADR, OpenAPI spec, ERD, panduan pengguna
├─ .github/workflows/  # CI/CD pipelines
├─ docker-compose.yml  # Dev environment lokal
├─ Makefile            # Perintah cepat (up, down, migrate, test, lint, fmt)
└─ TASK.md             # Roadmap & daftar tugas proyek
```

## Prasyarat Dev Lokal

- Docker & Docker Compose
- Make
- (Opsional lokal tanpa Docker) PHP 8.3+, Composer, Rust stable, Flutter 3.x

## Quick Start

```bash
cp .env.example .env
make up
make migrate
make seed
```

Lihat [TASK.md](TASK.md) untuk daftar lengkap tugas dan milestone, serta [docs/adr/](docs/adr/) untuk keputusan arsitektur.
