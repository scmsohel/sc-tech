# Handoff / current status

_Update this file at the end of every session._

## Status
- **Done:** Phase 0 (planning) and repo foundation: installer, deploy templates, scripts, docs, approved design images.
- **Not done:** no Laravel application code yet. `./install.sh` generates the base Laravel + Livewire + Filament app on first run.
- **Last updated:** 2026-12-19

## Environment (owner's setup)
- Proxmox **LXC**, Debian 13, 2 cores, 2 GB RAM, 20 GB disk, Nginx, PHP 8.4, MariaDB, Redis. Repo: https://github.com/scmsohel/sc-tech
- Later: moves to a VPS (not shared hosting) when complete.

## What the project is
One central site for the owner's projects, bots, automation, services, blog, docs, a future digital store, and finally a personal Central Payment Gateway whose API other sites (RedRose WiFi, Amar Hisab, client sites) can use. Full original requirement summary: `docs/ARCHITECTURE.md`.

## Next step: Phase 1 (needs owner approval to start)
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
- Homepage numbers (50+ projects, users, uptime, rating), blog titles, prices and the testimonial in the design images are mock data. Use real data or leave out.
- 3D hero illustrations in the design images are generated art; the owner will supply real image files, otherwise use simple icon illustrations.
