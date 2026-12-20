#!/usr/bin/env bash
# Re-applies deploy/nginx.conf.template to an existing install (keeps your domain).
# Skips if HTTPS was added by certbot (it edits the file itself). Safe: a failed test restores the old file.
set -euo pipefail
APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
CONF=/etc/nginx/sites-available/sc-tech

[ -f "$CONF" ] || { echo "No $CONF yet (install.sh creates it). Skipping."; exit 0; }
if grep -q 'ssl_certificate' "$CONF"; then
  echo "Nginx config has HTTPS (certbot). Not touching it. Compare with deploy/nginx.conf.template by hand if needed."; exit 0
fi

DOMAIN="$(awk '/^[[:space:]]*server_name/ {gsub(";","",$2); print $2; exit}' "$CONF")"
DOMAIN="${DOMAIN:-_}"
NEW="$(mktemp)"
sed -e "s|{{APP_DIR}}|$APP_DIR|g" -e "s|{{DOMAIN}}|$DOMAIN|g" "$APP_DIR/deploy/nginx.conf.template" > "$NEW"

if cmp -s "$NEW" "$CONF"; then rm -f "$NEW"; exit 0; fi

cp "$CONF" "$CONF.bak"
cp "$NEW" "$CONF"; rm -f "$NEW"
if nginx -t 2>/dev/null; then
  systemctl reload nginx && echo "Nginx config updated."
else
  cp "$CONF.bak" "$CONF"; nginx -t || true
  echo "New nginx config failed the test: old one restored."
fi
