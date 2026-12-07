# ADR-0004: Konvensi REST API v1

- **Status:** Accepted
- **Tanggal:** 2026-12-07

## Konteks
Klien mobile (Flutter) dan integrasi eksternal membutuhkan format respons, error, dan paginasi yang konsisten.

## Keputusan
1. Seluruh endpoint API berada di bawah prefix `/api/v1`.
2. Format respons JSON seragam:
   ```json
   {
     "success": true,
     "message": "OK",
     "data": {},
     "meta": {},
     "errors": null
   }
   ```
3. Dokumentasi OpenAPI di-generate otomatis (Scramble/Scribe) dan dipublikasikan ke `docs/api/`.
4. Filter dan sort menggunakan whitelist eksplisit di backend untuk mencegah injection atau query mahal.

## Konsekuensi
- Frontend dan mobile dapat memakai satu wrapper parser/interceptor `dio` yang konsisten.
