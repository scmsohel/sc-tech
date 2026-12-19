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

## Daily use

| Task | Command |
|---|---|
| Update to latest code | `./scripts/update.sh` |
| Backup (DB + uploads + .env) | `./scripts/backup.sh` (add to cron, copy off-server) |
| Queue worker status | `systemctl status sc-tech-queue` |
| Laravel logs | `storage/logs/laravel.log` |
| Admin panel | `/admin` |

## Move to another server

1. On the old server: `./scripts/backup.sh` and copy the files in `/var/backups/sc-tech/` out.
2. On the new Debian 13 machine: clone the repo, run `./install.sh`.
3. Restore: `gunzip < db_*.sql.gz | mariadb sc_tech`, extract `files_*.tar.gz` into the repo, and put the old `.env` back (keeps `APP_KEY`; a new key would invalidate encrypted data).
4. Point the domain at the new IP, then add HTTPS (`apt install certbot python3-certbot-nginx && certbot --nginx`).

## Repo map

```
install.sh              one-shot installer (Debian 13)
scripts/                update.sh, backup.sh
deploy/                 nginx + systemd templates (filled in by install.sh)
docs/                   HANDOFF, ROADMAP, ARCHITECTURE, DECISIONS, DESIGN, PAYMENT_SECURITY
docs/design-reference/  the approved homepage design images
AGENTS.md               rules for any AI/dev continuing the work
app/ resources/ ...     Laravel code (created by install.sh on first run)
```

## বাংলায় সংক্ষেপে

নতুন Debian 13 মেশিনে `git clone` করে `./install.sh` চালালেই পুরো Website, Admin Panel আর Database বসে যায়। অন্য সার্ভারে নিতে চাইলে `scripts/backup.sh` দিয়ে backup নিয়ে নতুন সার্ভারে install করে restore করলেই হবে। বাকি সব `docs/HANDOFF.md`-এ আছে।
