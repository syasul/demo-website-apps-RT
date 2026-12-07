#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/../.." && pwd)"
ENV_PROD="${ROOT_DIR}/infra/prod/.env.prod"

echo "=== RT Pro — Installer White-Label ==="
read -rp "Domain aplikasi (contoh: rt01.example.com): " APP_DOMAIN
read -rp "Email SSL Let's Encrypt: " ACME_EMAIL
read -rp "Password database PostgreSQL: " -s DB_PASSWORD
echo ""

HMAC_SECRET="$(openssl rand -hex 32)"
APP_KEY="base64:$(openssl rand -base64 32)"

cat > "$ENV_PROD" <<EOF
APP_NAME="RT Pro"
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_DOMAIN=${APP_DOMAIN}
APP_URL=https://${APP_DOMAIN}
ACME_EMAIL=${ACME_EMAIL}
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=rtpro
DB_USERNAME=rtpro
DB_PASSWORD=${DB_PASSWORD}

REDIS_HOST=redis
REDIS_PORT=6379
REDIS_URL=redis://redis:6379
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

ENGINE_PORT=8081
ENGINE_BASE_URL=http://engine:8081
LARAVEL_INTERNAL_URL=http://nginx/api/v1
INTERNAL_HMAC_SECRET=${HMAC_SECRET}
RUST_LOG=info
EOF

chmod 600 "$ENV_PROD"
echo "==> .env.prod dibuat. Memulai deploy..."
bash "${ROOT_DIR}/infra/prod/deploy.sh"

echo "==> Menjalankan seeder awal..."
docker compose -f "${ROOT_DIR}/infra/prod/docker-compose.prod.yml" --env-file "$ENV_PROD" \
  run --rm app php artisan db:seed --force

echo "=== Instalasi RT Pro selesai! Akses di https://${APP_DOMAIN} ==="
