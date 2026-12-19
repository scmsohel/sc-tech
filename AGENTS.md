# Instructions for any AI assistant or developer continuing this project

Read this, then `docs/HANDOFF.md` (current status + next step). Do not ask the owner to re-explain the project.

## The owner
- Owner: scmsohel. Writes Bangla/Banglish. Wants **short, plain answers**, not long technical explanations. Explain simply when he is unsure.
- **Do not start a new phase without his approval.** Test and review at the end of every phase.
- Site language: **English** (Bangla can be added later; keep strings translatable with `__()`).

## Hard rules
1. Stack is fixed: Laravel, Livewire, Alpine.js, Tailwind, Filament, MariaDB, Redis, Nginx, PHP 8.4, Debian 13. No Docker, no React/Inertia. Changing it needs the owner's OK (see `docs/DECISIONS.md`).
2. UI must follow the approved design in `docs/design-reference/` and `docs/DESIGN.md`. No generic templates.
3. **Payment Gateway is the LAST module** (Roadmap phases 6-9). Do not build it earlier. Keep a `PaymentProvider` interface in the Store so it plugs in later.
4. Everything must stay installable with `./install.sh` on a clean Debian 13 box. Any new system package, env var or cron job goes into `install.sh`, `deploy/` and `README.md` in the same commit.
5. Update `docs/HANDOFF.md` (status, what changed, exact next step) at the end of every working session, and commit it. This is how the next session continues without explanation.
6. Never commit secrets (`.env`, keys). Money is stored as integers (paisa), never floats.
7. Admin must be able to publish projects/bots/services/articles without a developer (Filament resources).
8. Every public page must work on mobile (375px), tablet (768px) and desktop (1280px+). Build mobile-first with Tailwind and check all three sizes before each review gate. The design images are desktop only; derive the mobile layout from them (stack cards, collapse the menu).

## Conventions
- Modular layout: `app/Modules/{Content,Store,Identity,Payment,...}`; modules talk through interfaces/events only.
- Roles/permissions via Spatie `laravel-permission` (add in Phase 1). Audit log for admin changes.
- Tests: Pest or PHPUnit, run `php artisan test` before each phase review.
- Commit small, message format: `phase-N: what changed`.
