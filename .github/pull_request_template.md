## Ringkasan Perubahan
<!-- Jelaskan perubahan yang dilakukan dan mengapa -->

## Tipe Perubahan
- [ ] Feat (fitur baru)
- [ ] Fix (perbaikan bug)
- [ ] Refactor
- [ ] Docs
- [ ] Chore / Infra

## Checklist Definition of Done
- [ ] Lulus lint & static analysis (`make lint`)
- [ ] Lulus semua test (`make test`)
- [ ] Ada test untuk jalur sukses + minimal 2 kasus gagal
- [ ] Isolasi tenant & policy otorisasi terverifikasi (jika relevan)
- [ ] Tidak ada data sensitif (NIK, KK, token, password) di log
- [ ] Migrasi dapat di-rollback (`down`) & seeder tetap berjalan (jika ada perubahan DB)
- [ ] `TASK.md` / dokumentasi API diperbarui jika relevan
