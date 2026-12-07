# Runbook Operasional — RT Pro

## 1. Deploy Produksi
```bash
cd /opt/rt-pro
bash infra/prod/deploy.sh
```

## 2. Restart Service Tertentu
```bash
docker compose -f infra/prod/docker-compose.prod.yml restart app queue engine
```

## 3. Backup & Restore PostgreSQL
Backup harian (jalankan via cron `0 2 * * *`):
```bash
bash /opt/rt-pro/infra/prod/backup.sh
```
Restore dari file dump:
```bash
docker exec -i rtpro-postgres pg_restore -U rtpro -d rtpro --clean --if-exists < /var/backups/rtpro/rtpro_YYYYMMDD_HHMMSS.dump
```

## 4. Health Check
- Liveness: `GET /up` (Laravel) dan `GET /healthz` (Rust `rt-engine`)
- Readiness / Deep: `GET /api/health/deep`

## 5. Rotasi Secret HMAC Internal
1. Generate secret baru: `openssl rand -hex 32`
2. Perbarui `INTERNAL_HMAC_SECRET` di `.env.prod`
3. Restart `app`, `queue`, dan `engine` secara bersamaan.
