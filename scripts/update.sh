#!/usr/bin/env bash
# Pull latest code and apply it. Run as root from anywhere.
set -euo pipefail
cd "$(dirname "$0")/.."
git pull --ff-only
export COMPOSER_ALLOW_SUPERUSER=1
composer install --no-interaction --optimize-autoloader
npm install --no-audit --no-fund && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan queue:restart
chown -R www-data:www-data storage bootstrap/cache
echo "Updated."
