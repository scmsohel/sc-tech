#!/usr/bin/env bash
# Allows uploading product files up to 60 MB in the admin (PHP default is only 2 MB).
# Safe to run many times. Needs root. Nginx already allows 64 MB (deploy/nginx.conf.template).
set -euo pipefail

INI=/etc/php/8.4/fpm/conf.d/99-sctech.ini
WANT=$'upload_max_filesize = 64M\npost_max_size = 66M\nmemory_limit = 256M\n'

if [ ! -d /etc/php/8.4/fpm/conf.d ]; then exit 0; fi

if [ "$(cat "$INI" 2>/dev/null || true)" != "${WANT%$'\n'}" ]; then
  printf '%s' "$WANT" > "$INI"
  systemctl reload php8.4-fpm 2>/dev/null || systemctl restart php8.4-fpm 2>/dev/null || true
  echo "PHP upload limit set to 64 MB."
fi
