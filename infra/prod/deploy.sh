#!/usr/bin/env bash
set -euo pipefail

COMPOSE_FILE="$(cd "$(dirname "$0")" && pwd)/docker-compose.prod.yml"
ENV_FILE="$(cd "$(dirname "$0")" && pwd)/.env.prod"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "ERROR: $ENV_FILE tidak ditemukan." >&2
  exit 1
fi

echo "==> Pulling latest images..."
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" pull

echo "==> Starting database & cache..."
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" up -d postgres redis

echo "==> Running migrations & caching config..."
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" run --rm app php artisan migrate --force
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" run --rm app php artisan config:cache
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" run --rm app php artisan route:cache

echo "==> Rolling restart services..."
docker compose -f "$COMPOSE_FILE" --env-file "$ENV_FILE" up -d --remove-orphans

echo "==> Verifying health..."
curl -fsS "https://$(grep '^APP_DOMAIN=' "$ENV_FILE" | cut -d= -f2)/api/health/deep" || true
echo "Deploy selesai!"
