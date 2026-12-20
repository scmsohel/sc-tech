#!/usr/bin/env bash
# Pull latest code and apply it. Run as root from anywhere.
set -euo pipefail
cd "$(dirname "$0")/.."
git pull --ff-only
export COMPOSER_ALLOW_SUPERUSER=1
# php8.4-sqlite3 is needed to run the tests (they use an in-memory database).
dpkg -s php8.4-sqlite3 >/dev/null 2>&1 || apt-get install -y --no-install-recommends php8.4-sqlite3
bash scripts/php-limits.sh
composer install --no-interaction --optimize-autoloader
bash scripts/ensure-packages.sh
npm install --no-audit --no-fund && npm run build
php artisan migrate --force
php artisan db:seed --class=RolesSeeder --force
php artisan db:seed --class=SiteDefaultsSeeder --force
php artisan optimize:clear
bash scripts/apply-nginx.sh
# One log file per day (keeps the disk from filling up).
if [ -f .env ] && ! grep -qE '^LOG_STACK=daily' .env; then
  if grep -qE '^LOG_STACK=' .env; then sed -i 's|^LOG_STACK=.*|LOG_STACK=daily|' .env; else echo 'LOG_STACK=daily' >> .env; fi
  grep -qE '^LOG_DAILY_DAYS=' .env || echo 'LOG_DAILY_DAYS=14' >> .env
fi
# Daily backup cron (added once).
[ -f /etc/cron.d/sc-tech-backup ] || echo "0 3 * * * root bash $(pwd)/scripts/backup.sh >> /var/log/sc-tech-backup.log 2>&1" > /etc/cron.d/sc-tech-backup
# Production: cache config/routes/views for speed. (Local installs skip this so changes show at once.)
if grep -qE '^APP_ENV=production' .env 2>/dev/null; then
  php artisan optimize
  php artisan filament:optimize 2>/dev/null || true
fi
php artisan queue:restart
chown -R www-data:www-data storage bootstrap/cache
echo "Updated."
