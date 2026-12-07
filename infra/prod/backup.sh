#!/usr/bin/env bash
set -euo pipefail

BACKUP_DIR="${BACKUP_DIR:-/var/backups/rtpro}"
RETENTION_DAYS="${RETENTION_DAYS:-30}"
TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
mkdir -p "$BACKUP_DIR"

echo "==> Backing up PostgreSQL..."
docker exec rtpro-postgres pg_dump -U "${DB_USERNAME:-rtpro}" -Fc "${DB_DATABASE:-rtpro}" \
  > "${BACKUP_DIR}/rtpro_${TIMESTAMP}.dump"

echo "==> Pruning backups older than ${RETENTION_DAYS} days..."
find "$BACKUP_DIR" -name "rtpro_*.dump" -type f -mtime +"$RETENTION_DAYS" -delete

echo "Backup selesai: ${BACKUP_DIR}/rtpro_${TIMESTAMP}.dump"
