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
