#!/usr/bin/env bash
# Makes sure the extra PHP packages this project needs are installed and set up.
# Safe to run many times. Called by install.sh and scripts/update.sh.
set -euo pipefail
cd "$(dirname "$0")/.."
export COMPOSER_ALLOW_SUPERUSER=1

if ! grep -q '"spatie/laravel-permission"' composer.json; then
  composer require spatie/laravel-permission --no-interaction
fi

# Publishes config/permission.php and the roles/permissions migration (only once).
if [ ! -f config/permission.php ]; then
  php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --no-interaction
fi

# Error monitoring (Sentry) is installed only when a DSN is set in .env (SENTRY_LARAVEL_DSN=...).
if [ -f .env ] && grep -qE '^SENTRY_LARAVEL_DSN=.+' .env && ! grep -q '"sentry/sentry-laravel"' composer.json; then
  composer require sentry/sentry-laravel --no-interaction
fi
