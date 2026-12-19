# Handoff / current status

_Update this file at the end of every session._

## Status
- **Done:** Phase 0 (planning) and repo foundation: installer, deploy templates, scripts, docs, approved design images.
- **First install:** `install.sh` ran successfully on the owner's LXC (2026-12-19) after fixes: executable bit, `--no-install-recommends`, disk check. The site loads. Owner should still confirm `/admin` login works before Phase 1.
- **Not done:** no custom application code yet, only the base Laravel + Livewire + Filament app that `./install.sh` generates.
- **Last updated:** 2026-12-19

## Environment (owner's setup)
- Proxmox **LXC**, Debian 13, 2 cores, 2 GB RAM, 20 GB disk, Nginx, PHP 8.4, MariaDB, Redis. Repo: https://github.com/scmsohel/sc-tech
- Later: moves to a VPS (not shared hosting) when complete.

## What the project is
One central site for the owner's projects, bots, automation, services, blog, docs, a future digital store, and finally a personal Central Payment Gateway whose API other sites (RedRose WiFi, Amar Hisab, client sites) can use. Full original requirement summary: `docs/ARCHITECTURE.md`.

## Phase 1: APPROVED by owner on 2026-12-19, in progress
Status notes for the next session:
- Only our foundation files are tracked in git. The Laravel/Filament app that `install.sh` generates is NOT in the repo (untracked on the owner's LXC). First Phase 1 job: commit the full app to the repo, then build on it. To sync the LXC afterwards: `cd /var/www/sc-tech && git fetch origin && git reset --hard origin/main && ./scripts/update.sh` (`.env`, `vendor`, `node_modules` are ignored, so they stay).
- The review sandbox cannot reach Packagist and the owner is on the Free plan, which has no allowed-domains option. So Laravel cannot be installed or tested in the sandbox. Workflow instead: the owner pastes the real scaffold files and package versions from the LXC, code is written against exactly those, pushed to GitHub, and the owner runs `git fetch origin && git reset --hard origin/main && ./scripts/update.sh && php artisan test` on the LXC and pastes any errors.

## Phase 1 plan (steps)
1. Run `./install.sh` on the LXC; confirm site loads and `/admin` login works. Fix any installer issues first.
2. Install Spatie `laravel-permission`; roles: super-admin, editor, customer. Restrict Filament panel to staff.
3. Audit log (who changed what) for admin actions.
4. Design system in Tailwind: tokens from `docs/DESIGN.md`, Plus Jakarta Sans, dark/light toggle (Alpine, saved in localStorage, respects system setting), shared Blade components (button, card, badge, section heading).
5. Base layout (nav, footer) matching `docs/design-reference/home-english.png`.
6. Tests for login/roles. **Review gate:** owner logs in, roles work.

## Open questions for the owner
- Is "SC Tech" the final brand name and logo? (Assumed yes.)
- Domain name (needed for HTTPS and production `APP_URL`).
- Payment model (A/B/C in `docs/PAYMENT_SECURITY.md`): decide before Phase 6, not before.

## Known limits / notes
- `install.sh` was written without being run in a live Debian 13 box. First run may need small fixes (Filament install flags, package names). Treat the first run as Phase 1 step 1.
- 2026-12-19 review (static, not run): scripts were committed without the executable bit, so `./install.sh` gave "Permission denied". Fixed (mode 755 on `install.sh`, `scripts/*.sh`). Syntax and line endings are fine. Laravel/Filament install could not be tested in the review sandbox (Packagist blocked), so it still needs the first real run.
- First real run (2026-12-19) failed at apt with "No space left on device". Fixed: `--no-install-recommends` (the default pulled in ~250 packages incl. mesa/llvm), `apt-get clean`, and a pre-check that `/` has at least 4000 MB free. Owner must confirm the LXC root disk really is 20 GB (`df -h /`).
- Fresh Debian needs `git` before cloning: `apt-get update && apt-get install -y git`. Clone to `/var/www/sc-tech`, not `/root` (nginx user `www-data` cannot read `/root`).
- `install.sh` hides errors from `filament:install` and `make:filament-user` (`|| true`). If `/admin` is 404 or login fails, run those two commands by hand and read the error.
- With `APP_ENV=production`, Filament returns 403 on `/admin` until the `User` model implements `FilamentUser::canAccessPanel()`. Do this in Phase 1 (staff-only access via roles). Until then use the default `APP_ENV=local`.
- Do not run `php artisan` as root after install without fixing ownership afterwards (`chown -R www-data:www-data storage bootstrap/cache`), otherwise new log files owned by root cause 500 errors. `scripts/update.sh` already does this.
- Homepage numbers (50+ projects, users, uptime, rating), blog titles, prices and the testimonial in the design images are mock data. Use real data or leave out.
- 3D hero illustrations in the design images are generated art; the owner will supply real image files, otherwise use simple icon illustrations.
