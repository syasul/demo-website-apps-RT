# ADR-0002: Strategi Multi-Tenant Single Database

- **Status:** Accepted
- **Tanggal:** 2026-12-07

## Konteks
RT Pro adalah SaaS multi-RT/RW di mana setiap RT atau RW merupakan tenant terisolasi, dengan kebutuhan laporan agregat tingkat RW terhadap RT di bawahnya.

## Keputusan
1. Menggunakan **single database dengan kolom `tenant_id`** pada seluruh tabel data milik tenant.
2. **Primary key publik:** UUID v7; seluruh timestamp disimpan dalam UTC (ditampilkan dalam WIB / `Asia/Jakarta`).
3. **Soft delete** wajib pada data penting (`residents`, `households`, `letter_requests`, `invoices`, dsb.).
4. **Isolasi di Laravel:** Trait `BelongsToTenant` dengan global scope dan auto-fill `tenant_id` yang di-resolve **dari token user terautentikasi** (bukan header HTTP yang dapat dipalsukan).
5. **Isolasi di Rust:** Setiap query SQLx wajib menyertakan filter `tenant_id` eksplisit.
6. **Hierarki RW → RT:** Menggunakan `parent_tenant_id` pada tabel `tenants`.
7. **Verifikasi otomatis:** Test isolasi lintas tenant wajib dijalankan di CI.

## Konsekuensi
- Biaya operasional dan migrasi skema jauh lebih sederhana dibanding database-per-tenant.
- Disiplin query & test isolasi mutlak diperlukan untuk mencegah kebocoran data antar tenant.
