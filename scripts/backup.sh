#!/usr/bin/env bash
# Database + uploaded files backup. Keeps 14 days. Cron example:
#   0 3 * * * /var/www/sc-tech/scripts/backup.sh
set -euo pipefail
APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
DEST="${BACKUP_DIR:-/var/backups/sc-tech}"
STAMP="$(date +%F_%H%M)"
mkdir -p "$DEST"
set -a; . "$APP_DIR/.env"; set +a
mysqldump --single-transaction -u"$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" | gzip > "$DEST/db_$STAMP.sql.gz"
tar -czf "$DEST/files_$STAMP.tar.gz" -C "$APP_DIR" storage/app
cp "$APP_DIR/.env" "$DEST/env_$STAMP" && chmod 600 "$DEST/env_$STAMP"
find "$DEST" -type f -mtime +14 -delete
echo "Backup saved in $DEST (copy it OFF this server too)."
