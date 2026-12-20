#!/usr/bin/env bash
# SC Tech - one-shot installer for a fresh Debian 13 (LXC, VM or VPS).
# Usage (as root, from inside the cloned repo):
#   ./install.sh
# Optional env vars:
#   DOMAIN=example.com   APP_ENV=production|local   ADMIN_EMAIL=you@x.com   ADMIN_PASSWORD=...
# Safe to re-run: every step checks before it changes anything.
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DOMAIN="${DOMAIN:-_}"
APP_ENV="${APP_ENV:-local}"
DB_NAME="${DB_NAME:-sc_tech}"
DB_USER="${DB_USER:-sc_tech}"
ADMIN_NAME="${ADMIN_NAME:-Admin}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@sctech.local}"
GEN_ADMIN_PASS=0
if [ -z "${ADMIN_PASSWORD:-}" ]; then ADMIN_PASSWORD="$(openssl rand -base64 12 | tr -d '=+/')"; GEN_ADMIN_PASS=1; fi

say() { printf '\n\033[1;35m==> %s\033[0m\n' "$*"; }
die() { printf '\033[1;31mERROR: %s\033[0m\n' "$*" >&2; exit 1; }

[ "$(id -u)" -eq 0 ] || die "Run as root (sudo ./install.sh)"
. /etc/os-release
[ "${ID:-}" = "debian" ] || die "This script targets Debian 13. Found: ${PRETTY_NAME:-unknown}"
[ "${VERSION_ID:-0}" -ge 13 ] || die "Debian 13 (trixie) or newer required (PHP 8.4 in default repos)."

FREE_MB="$(df -Pm / | awk 'NR==2 {print $4}')"
[ "$FREE_MB" -ge 4000 ] || die "Only ${FREE_MB} MB free on /. Need at least 4000 MB. Run 'df -h' and make the disk bigger (Proxmox: container > Resources > Root Disk > Resize)."

say "1/9 Installing system packages"
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get install -y --no-install-recommends nginx mariadb-server redis-server git unzip curl ca-certificates openssl rsync \
  php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip \
  php8.4-bcmath php8.4-intl php8.4-gd php8.4-redis php8.4-sqlite3 composer nodejs npm
apt-get clean
systemctl enable --now mariadb redis-server nginx php8.4-fpm
bash "$APP_DIR/scripts/php-limits.sh"   # 64 MB uploads for store product files

say "2/9 Swap (low-RAM safety for composer/npm builds)"
MEM_MB=$(awk '/MemTotal/ {print int($2/1024)}' /proc/meminfo)
if [ "$MEM_MB" -lt 3500 ] && [ "$(swapon --show --noheadings | wc -l)" -eq 0 ]; then
  if fallocate -l 1G /swapfile 2>/dev/null && chmod 600 /swapfile && mkswap /swapfile >/dev/null && swapon /swapfile; then
    grep -q '/swapfile' /etc/fstab || echo '/swapfile none swap sw 0 0' >> /etc/fstab
    echo "1G swap enabled."
  else
    echo "Could not create swap (common in LXC). Add swap in the Proxmox container settings instead."
  fi
fi

say "3/9 Database"
if [ ! -f "$APP_DIR/.env" ]; then DB_PASS="$(openssl rand -base64 18 | tr -d '=+/')"; else DB_PASS="$(grep -E '^DB_PASSWORD=' "$APP_DIR/.env" | cut -d= -f2-)"; fi
[ -n "$DB_PASS" ] || DB_PASS="$(openssl rand -base64 18 | tr -d '=+/')"
mariadb -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost'; FLUSH PRIVILEGES;"

say "4/9 Laravel scaffold (only if this repo has no app yet)"
if [ ! -f "$APP_DIR/artisan" ]; then
  TMP="$(mktemp -d)"
  COMPOSER_ALLOW_SUPERUSER=1 composer create-project laravel/laravel "$TMP/app" --prefer-dist --no-interaction
  rsync -a --ignore-existing "$TMP/app/" "$APP_DIR/"   # never overwrites our own files
  rm -rf "$TMP"
fi
cd "$APP_DIR"

say "5/9 PHP dependencies"
export COMPOSER_ALLOW_SUPERUSER=1
if ! grep -q '"filament/filament"' composer.json; then
  composer require filament/filament livewire/livewire --no-interaction
fi
if [ "$APP_ENV" = "production" ]; then composer install --no-dev --optimize-autoloader --no-interaction
else composer install --no-interaction; fi
bash scripts/ensure-packages.sh   # Spatie roles package + its migration (safe to repeat)

say "6/9 Environment file"
[ -f .env ] || cp -n .env.example .env 2>/dev/null || true
setenv() { if grep -qE "^#?\s*$1=" .env; then sed -i "s|^#\?\s*$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi; }
setenv APP_NAME '"SC Tech"'
setenv APP_ENV "$APP_ENV"
setenv APP_DEBUG "$([ "$APP_ENV" = production ] && echo false || echo true)"
setenv APP_URL "http://$([ "$DOMAIN" = _ ] && hostname -I | awk '{print $1}' || echo "$DOMAIN")"
setenv DB_CONNECTION mariadb
setenv DB_HOST 127.0.0.1
setenv DB_PORT 3306
setenv DB_DATABASE "$DB_NAME"
setenv DB_USERNAME "$DB_USER"
setenv DB_PASSWORD "$DB_PASS"
setenv SESSION_DRIVER redis
setenv CACHE_STORE redis
setenv QUEUE_CONNECTION redis
setenv REDIS_CLIENT phpredis
setenv REDIS_HOST 127.0.0.1
setenv LOG_STACK daily          # one log file per day instead of one endless file
setenv LOG_DAILY_DAYS 14
grep -qE '^APP_KEY=base64' .env || php artisan key:generate --force

say "7/9 Frontend build, migrations, admin user"
npm install --no-audit --no-fund
npm run build
php artisan migrate --force
php artisan storage:link 2>/dev/null || true
if [ ! -f app/Providers/Filament/AdminPanelProvider.php ]; then php artisan filament:install --panels --no-interaction || true; fi
if ! php artisan tinker --execute='echo \App\Models\User::where("email","'"$ADMIN_EMAIL"'")->exists() ? "yes":"no";' 2>/dev/null | grep -q yes; then
  php artisan make:filament-user --name="$ADMIN_NAME" --email="$ADMIN_EMAIL" --password="$ADMIN_PASSWORD" || true
fi
php artisan db:seed --class=RolesSeeder --force   # roles + first admin becomes super-admin
php artisan db:seed --class=SiteDefaultsSeeder --force   # settings + homepage blocks (never overwrites edits)
php artisan db:seed --class=ContentSeeder --force        # 3 sample projects, only if there are none
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
[ "$APP_ENV" = production ] && php artisan optimize || true

say "8/9 Nginx"
sed -e "s|{{APP_DIR}}|$APP_DIR|g" -e "s|{{DOMAIN}}|$DOMAIN|g" deploy/nginx.conf.template > /etc/nginx/sites-available/sc-tech
ln -sf /etc/nginx/sites-available/sc-tech /etc/nginx/sites-enabled/sc-tech
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

say "9/9 Queue worker + scheduler"
sed -e "s|{{APP_DIR}}|$APP_DIR|g" deploy/sc-tech-queue.service.template > /etc/systemd/system/sc-tech-queue.service
systemctl daemon-reload && systemctl enable --now sc-tech-queue
echo "* * * * * www-data cd $APP_DIR && php artisan schedule:run >> /dev/null 2>&1" > /etc/cron.d/sc-tech-scheduler

# Daily backup at 03:00 (copy it off the server too: see docs/GO_LIVE.md)
echo "0 3 * * * root bash $APP_DIR/scripts/backup.sh >> /var/log/sc-tech-backup.log 2>&1" > /etc/cron.d/sc-tech-backup

say "DONE"
IP="$(hostname -I | awk '{print $1}')"
echo "Site:   http://${IP}/"
echo "Admin:  http://${IP}/admin"
echo "Login:  $ADMIN_EMAIL"
[ "$GEN_ADMIN_PASS" -eq 1 ] && echo "Password (shown once, save it): $ADMIN_PASSWORD"
echo "Check:  php artisan sctech:preflight   (before going live: docs/GO_LIVE.md)"
echo "Next:   read docs/HANDOFF.md"
