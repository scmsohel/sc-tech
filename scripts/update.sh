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
php artisan queue:restart
chown -R www-data:www-data storage bootstrap/cache
echo "Updated."
