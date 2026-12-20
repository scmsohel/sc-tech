#!/usr/bin/env bash
# Restore a backup made by backup.sh. Run as root. Replaces the CURRENT database and files.
#
#   scripts/restore.sh /var/backups/sc-tech/db_2026-12-22_0300.sql.gz /var/backups/sc-tech/files_2026-12-22_0300.tar.gz
#
# Either argument can be skipped with "-" (restore only the database or only the files).
# Practise this on a test server before you need it.
set -euo pipefail

DB="${1:-}"; FILES="${2:-}"
if [ -z "$DB" ] || [ -z "$FILES" ]; then
  echo "Usage: $0 <db_....sql.gz | -> <files_....tar.gz | ->"; exit 1
fi

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
envval() { grep -E "^$1=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//"; }

echo "This REPLACES the current data of the site in $APP_DIR."
read -r -p "Type YES to continue: " ANSWER
[ "$ANSWER" = "YES" ] || { echo "Cancelled."; exit 1; }

cd "$APP_DIR"
php artisan down || true

if [ "$DB" != "-" ]; then
  gzip -t "$DB"
  CNF="$(mktemp)"; trap 'rm -f "$CNF"' EXIT
  printf '[client]\nuser=%s\npassword=%s\nhost=%s\n' "$(envval DB_USERNAME)" "$(envval DB_PASSWORD)" "$(envval DB_HOST)" > "$CNF"
  gunzip -c "$DB" | mysql --defaults-extra-file="$CNF" "$(envval DB_DATABASE)"
  echo "Database restored."
fi

if [ "$FILES" != "-" ]; then
  gzip -t "$FILES"
  tar -xzf "$FILES" -C "$APP_DIR"
  chown -R www-data:www-data storage
  echo "Files restored."
fi

php artisan optimize:clear
php artisan up
echo "Done. Open the site and the admin and check."
