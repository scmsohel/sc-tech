#!/usr/bin/env bash
# Backup: database + uploaded/private files (storage/app) + .env.
# Run as root. Cron (install.sh sets this up): 0 3 * * * root /path/to/scripts/backup.sh
#
# Optional settings (environment or /etc/sc-tech-backup.conf):
#   BACKUP_DIR=/var/backups/sc-tech     where backups go
#   BACKUP_KEEP_DAYS=14                 how long to keep them
#   BACKUP_RCLONE_REMOTE=remote:folder  copy off this server with rclone (recommended)
#   BACKUP_RSYNC_TARGET=user@host:/dir  or copy with rsync over ssh
set -euo pipefail
umask 077

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
[ -f /etc/sc-tech-backup.conf ] && . /etc/sc-tech-backup.conf
DEST="${BACKUP_DIR:-/var/backups/sc-tech}"
KEEP="${BACKUP_KEEP_DAYS:-14}"
STAMP="$(date +%F_%H%M)"

mkdir -p "$DEST"; chmod 700 "$DEST"

# Read only the DB_* lines of .env (the whole file is not safe to "source").
envval() { grep -E "^$1=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//"; }
DB_NAME="$(envval DB_DATABASE)"; DB_USER="$(envval DB_USERNAME)"; DB_PASS="$(envval DB_PASSWORD)"
DB_HOST="$(envval DB_HOST)"; DB_HOST="${DB_HOST:-127.0.0.1}"

# Password goes through a temporary file, never on the command line (other users could see it in `ps`).
CNF="$(mktemp)"; trap 'rm -f "$CNF"' EXIT
printf '[client]\nuser=%s\npassword=%s\nhost=%s\n' "$DB_USER" "$DB_PASS" "$DB_HOST" > "$CNF"

DBFILE="$DEST/db_$STAMP.sql.gz"
mysqldump --defaults-extra-file="$CNF" --single-transaction --routines "$DB_NAME" | gzip > "$DBFILE"
gzip -t "$DBFILE"   # fails the script if the archive is broken

FILES="$DEST/files_$STAMP.tar.gz"
tar -czf "$FILES" -C "$APP_DIR" storage/app
gzip -t "$FILES"

cp "$APP_DIR/.env" "$DEST/env_$STAMP"

find "$DEST" -type f \( -name 'db_*' -o -name 'files_*' -o -name 'env_*' \) -mtime +"$KEEP" -delete

# Copy off this server. A backup on the same disk is lost together with the server.
if [ -n "${BACKUP_RCLONE_REMOTE:-}" ]; then
  rclone copy "$DEST" "$BACKUP_RCLONE_REMOTE" --include "*_$STAMP*"
  echo "Copied to $BACKUP_RCLONE_REMOTE"
elif [ -n "${BACKUP_RSYNC_TARGET:-}" ]; then
  rsync -a --include "*_$STAMP*" --exclude '*' "$DEST/" "$BACKUP_RSYNC_TARGET/"
  echo "Copied to $BACKUP_RSYNC_TARGET"
else
  echo "WARNING: no off-site copy configured (BACKUP_RCLONE_REMOTE or BACKUP_RSYNC_TARGET)."
fi

date +%s > "$DEST/last-backup"   # read by: php artisan sctech:preflight
echo "Backup OK: $DBFILE and $FILES"
