# SC Tech

Central digital platform: project/bot/service showcase, blog, docs, digital store, and (last) a personal Central Payment Gateway.

**Stack:** Laravel + Livewire + Alpine.js + Tailwind CSS + Filament (admin) + MariaDB + Redis, on Debian 13 / PHP 8.4 / Nginx. No Docker.

> Working on this with an AI assistant, or picking it up in a new session/account? Read **[AGENTS.md](AGENTS.md)** and **[docs/HANDOFF.md](docs/HANDOFF.md)** first. They hold every decision and the exact next step, so nothing needs re-explaining.

## Install on any fresh Debian 13 machine (LXC, VM or VPS)

Minimum: 2 CPU cores, 2 GB RAM (add 1 GB swap). Disk: 8 GB is the bare minimum to install (the installer needs about 4-5 GB free and refuses to run with less than 4 GB), 20 GB is recommended for development/test, 40 GB or more for a live server (uploads, store files, backups).

```bash
apt update && apt install -y git
git clone https://github.com/scmsohel/sc-tech.git /var/www/sc-tech
cd /var/www/sc-tech
./install.sh
```

The script installs Nginx, PHP 8.4, MariaDB, Redis and Node, creates the database, builds the app, creates an admin user, and starts the queue worker. It is safe to re-run. At the end it prints the site URL, `/admin` login and a one-time password.

Options (environment variables):

```bash
DOMAIN=example.com APP_ENV=production ADMIN_EMAIL=you@example.com ADMIN_PASSWORD='choose-one' ./install.sh
```

Proxmox LXC settings: Debian 13 template, unprivileged, 2 cores, 2 GB RAM, 1 GB swap, 20 GB disk. No special features needed (Docker is not used).

## Behind an HTTPS proxy / domain

If visitors open the site through a domain with HTTPS (Cloudflare, Nginx Proxy Manager ...), set these in `.env`, then run `php artisan optimize:clear`:

```
APP_URL=https://your-domain.example
TRUSTED_PROXIES=*
```

Without `APP_URL=https://...` the login form posts to an `http://` address and the browser silently blocks it (Sign in does nothing).

After running any `php artisan ...` command as root, fix ownership: `chown -R www-data:www-data storage bootstrap/cache`.

## Daily use

| Task | Command |
|---|---|
| Update to latest code | `./scripts/update.sh` |
| Backup (DB + uploads + .env) | `./scripts/backup.sh` (add to cron, copy off-server) |
| Queue worker status | `systemctl status sc-tech-queue` |
| Laravel logs | `storage/logs/laravel.log` |
| Admin panel | `/admin` (staff only: super-admin, editor) |
| Run the tests | `php artisan test` (uses an in-memory database, never the real one) |
| Design preview (local installs only) | `/design-system` |

## Publishing content (Admin)

Log in at `/admin`. Left menu:

| Menu | What you do there |
|---|---|
| Content > Projects, Bots & Services | Add/edit items (tabs for each type). Fill title, tagline, text, images, link. Set **Published** to show it, **Draft** to hide it. Drag rows to reorder. |
| Content > Blog | Write articles (draft, publish now, or pick a future date). |
| Content > Docs | Documentation pages, can be nested under a parent page. |
| Library > Media / Categories / Tags | Upload images once and copy their link; manage categories and tags. |
| Store > Products | Digital products: price in taka, files (private), type (download / licence key / subscription), publish. Editors can manage products. |
| Store > Orders | Customer orders (super-admin only). When the money arrives in your bKash/Nagad/Rocket, open the order and press **Mark as paid**. A number badge shows payments waiting to be checked. |
| Store > Licences | Licence keys created when orders are paid. Revoke or re-activate (super-admin only). |
| Site > Homepage | Edit the homepage blocks (hero text, buttons, ...). Switch blocks on/off. |
| Site > Settings | Tagline, footer text, contact and social links (super-admin only). |

Sample data: `install.sh` adds 3 sample projects the first time. On an older install run `php artisan db:seed --class=ContentSeeder` once (it does nothing if you already have items).
This content is shown on the public site: `/projects`, `/bots`, `/services`, `/blog`, `/docs` (only published items; drafts and future-dated items stay hidden). Homepage blocks can be reordered or hidden in Site > Homepage. `/sitemap.xml` and `/robots.txt` are generated automatically (submit the sitemap in Google Search Console after launch).

## Digital store (Phase 4)
The store is **closed** until you switch it on: Site > Settings > *Open the digital store*. While closed, `/store` shows "Coming soon" and product pages give 404.

To open it:
1. Site > Settings: fill your bKash / Nagad / Rocket number (a method appears at checkout only if its number is filled) and switch the store on.
2. Store > Products: add a product, upload files (stored privately, up to 60 MB each), set it to Published.
3. A buyer clicks **Buy Now**, enters name/email, picks a method, sends the money, then enters the sender number and TrxID on their private order page (no account needed).
4. You see the order in Store > Orders (badge = to check). After you confirm the money arrived, press **Mark as paid**. The buyer's order page then shows the download links and licence keys. Free products (price 0) are delivered at once.

Downloads are streamed by the app only for paid orders, limited per file (default 5). Buyers who lose the link can use `/orders/track` (order number + email). `scripts/php-limits.sh` (run by install.sh/update.sh) raises the PHP upload limit to 64 MB.

## Going live, backups, security (Phase 5)
Full checklist: **`docs/GO_LIVE.md`**. Short version:
- `php artisan sctech:preflight` checks the live settings (debug off, https, backup recent, admin user, store numbers ...).
- Backups run daily at 03:00 (`scripts/backup.sh`, kept 14 days). Set `BACKUP_RCLONE_REMOTE` or `BACKUP_RSYNC_TARGET` in `/etc/sc-tech-backup.conf` to copy them off the server. Restore with `scripts/restore.sh`.
- HTTPS on a VPS: `scripts/enable-https.sh domain email`. Firewall + fail2ban on a new VPS: `scripts/harden-vps.sh` (opt-in).
- Two-factor sign-in (authenticator app): Admin > your name > Profile. Make it compulsory with `ADMIN_2FA_REQUIRED=true` in `.env`.
- `/health` for uptime monitors. Optional error monitoring: `SENTRY_LARAVEL_DSN=` in `.env`.
- The site sends security headers (nosniff, frame, referrer, HSTS on https); private pages (admin, orders, checkout) are never cached or indexed.

## Users and roles

| Role | Can do |
|---|---|
| super-admin | everything, including System > Users and System > Audit log |
| editor | open `/admin` and manage all content (projects, blog, docs, media, homepage). Not Users, Audit log or Settings |
| customer | no admin access (for the future store) |

The first admin created by `install.sh` is made super-admin automatically. Create more staff in `/admin` > System > Users. Every create/change/delete, sign-in and role change is recorded in System > Audit log.

## Move to another server

1. On the old server: `./scripts/backup.sh` and copy the files in `/var/backups/sc-tech/` out.
2. On the new Debian 13 machine: clone the repo, run `./install.sh`.
3. Restore: `gunzip < db_*.sql.gz | mariadb sc_tech`, extract `files_*.tar.gz` into the repo, and put the old `.env` back (keeps `APP_KEY`; a new key would invalidate encrypted data).
4. Point the domain at the new IP, then add HTTPS (`apt install certbot python3-certbot-nginx && certbot --nginx`).

## Repo map

```
install.sh              one-shot installer (Debian 13)
scripts/                update.sh, backup.sh, ensure-packages.sh
deploy/                 nginx + systemd templates (filled in by install.sh)
docs/                   HANDOFF, ROADMAP, ARCHITECTURE, DECISIONS, DESIGN, PAYMENT_SECURITY
docs/design-reference/  the approved homepage design images
AGENTS.md               rules for any AI/dev continuing the work
app/ resources/ ...     Laravel code. Files we changed are in git; the rest of the Laravel
                        skeleton is generated by install.sh on first run.
```

## বাংলায় সংক্ষেপে

নতুন Debian 13 মেশিনে `git clone` করে `./install.sh` চালালেই পুরো Website, Admin Panel আর Database বসে যায়। অন্য সার্ভারে নিতে চাইলে `scripts/backup.sh` দিয়ে backup নিয়ে নতুন সার্ভারে install করে restore করলেই হবে। বাকি সব `docs/HANDOFF.md`-এ আছে।
