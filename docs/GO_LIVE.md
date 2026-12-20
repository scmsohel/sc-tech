# Go-live checklist (moving SC Tech to a public VPS)

Do the steps in order. Anything marked **(optional)** can wait. Check at the end with `php artisan sctech:preflight`.

## 1. Server
- New VPS with Debian 13 (2 GB RAM and 40 GB disk or more). Log in with an SSH key.
- **(recommended)** `CONFIRM=yes sudo -E ./scripts/harden-vps.sh` after cloning the repo: firewall (SSH, 80, 443 only), fail2ban, automatic security updates. Not for Proxmox LXC.

## 2. Install
```
git clone https://github.com/scmsohel/sc-tech.git && cd sc-tech
DOMAIN=example.com APP_ENV=production ADMIN_EMAIL=you@example.com ./install.sh
```
Save the admin password it prints (shown once).

## 3. Domain and HTTPS
- Point the domain's DNS (A record) to the server IP and wait until it works.
- Directly on the internet: `sudo ./scripts/enable-https.sh example.com you@example.com` (free Let's Encrypt, renews itself, sets `APP_URL=https://...`).
- Behind Cloudflare or another proxy that already gives HTTPS: set `APP_URL=https://example.com` and `TRUSTED_PROXIES=*` in `.env`, then `php artisan optimize:clear`.
- The site sends HSTS and a secure session cookie automatically once `APP_URL` starts with `https://`.

## 4. Admin account
- Sign in, open your name (top right) > **Profile**: set a long password (14+ characters) and **turn on two-factor sign-in** (authenticator app). Save the recovery codes somewhere safe, away from the server.
- Create your own super-admin in System > Users, then delete the first `admin@sctech.local` user.
- When every staff member has two-factor, add `ADMIN_2FA_REQUIRED=true` to `.env` and run `php artisan optimize:clear` (staff without it will be forced to set it up).

## 5. Content and settings
- Site > Settings: tagline, contact email/phone, social links.
- Replace or delete sample content; check every public page on a phone.
- Digital store: only switch it on after one real test purchase (README > Digital store) and with your payment numbers set.
- Legal pages (Privacy Policy, Terms) are not built: write the real text first, then ask for those pages.

## 6. Backups (do not skip)
- `install.sh` and `update.sh` add a daily 03:00 backup (database + uploaded and private files + `.env`) in `/var/backups/sc-tech`, kept 14 days.
- **A backup on the same server dies with the server. Copy it away.** Create `/etc/sc-tech-backup.conf` with one of:
  ```
  BACKUP_RCLONE_REMOTE=myremote:sc-tech-backups     # needs: apt install rclone, then: rclone config
  BACKUP_RSYNC_TARGET=user@other-server:/backups/sc-tech
  ```
- Run `sudo scripts/backup.sh` once by hand and check it says "Backup OK".
- **Practise a restore** on a test server: `scripts/restore.sh <db file> <files file>`. A backup you never restored is only a hope.
- The `.env` copy holds secrets: keep the backup folder private (it is created with mode 700).

## 7. Monitoring
- Uptime: add `https://example.com/health` to a free monitor (UptimeRobot, Better Stack). It answers 200 when the database and cache work, 503 otherwise.
- Errors **(optional, recommended)**: make a free project at sentry.io (platform Laravel), then add `SENTRY_LARAVEL_DSN=...` to `.env` and run `./scripts/update.sh` (it installs the package). Errors then arrive by email.
- Logs: `storage/logs/laravel-DATE.log` (one file per day, 14 days kept). Audit log of staff actions: Admin > System > Audit log.
- Disk space: check now and then with `df -h /`. Backups and product files are the biggest users.

## 8. Final checks
- `php artisan sctech:preflight` shows no FAIL.
- `curl -I https://example.com` shows `Strict-Transport-Security` and `X-Frame-Options`.
- Open `/admin` from a private window: login asks for the 2FA code.
- Submit `https://example.com/sitemap.xml` in Google Search Console.
- Run a speed/mobile check (PageSpeed Insights) and fix anything big.

## Security notes
- Staff roles: super-admin (all), editor (content and products, not users, orders, licences, settings, audit log).
- Orders and licences hold customer data: super-admin only; the audit log never stores customer email, phone, order link, licence keys or 2FA secrets.
- Product files are on the private disk and only streamed to paid orders (limited per file).
- Not done yet (add when needed): Content-Security-Policy header (Filament/Livewire need inline scripts, test first), rate limiting of the admin login at nginx level (Filament already limits attempts), email sending (no mail config yet), a professional penetration test (planned before the payment gateway, Phase 9).
