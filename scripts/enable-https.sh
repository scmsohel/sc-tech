#!/usr/bin/env bash
# Free HTTPS (Let's Encrypt) for a server that is directly on the internet (a VPS).
# NOT needed behind Cloudflare / a proxy that already does HTTPS (use TRUSTED_PROXIES instead).
# Needs: the domain's DNS already points to this server, ports 80 and 443 open.
#
#   sudo ./scripts/enable-https.sh example.com you@example.com
set -euo pipefail
DOMAIN="${1:-}"; EMAIL="${2:-}"
[ -n "$DOMAIN" ] && [ -n "$EMAIL" ] || { echo "Usage: $0 <domain> <email>"; exit 1; }
APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"

apt-get install -y --no-install-recommends certbot python3-certbot-nginx
certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos -m "$EMAIL" --redirect

cd "$APP_DIR"
if grep -qE '^APP_URL=' .env; then sed -i "s|^APP_URL=.*|APP_URL=https://$DOMAIN|" .env; else echo "APP_URL=https://$DOMAIN" >> .env; fi
php artisan optimize:clear
systemctl list-timers 2>/dev/null | grep -q certbot && echo "Automatic renewal is active." || echo "Check renewal: certbot renew --dry-run"
echo "HTTPS is on: https://$DOMAIN"
