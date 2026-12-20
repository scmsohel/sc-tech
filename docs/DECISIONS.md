# Decisions log

| Date | Decision | Why |
|---|---|---|
| 2026-12 | Payment Gateway built last | Owner wants the platform live first; payment is the riskiest part |
| 2026-12 | Stack: Laravel + Livewire + Alpine + Tailwind + Filament + MariaDB (+ Redis) | Owner's choice. Filament gives admin/merchant CRUD fast; one codebase; server-rendered SEO |
| 2026-12 | Replaces earlier idea of React + Inertia + shadcn + PostgreSQL | Simpler to run and maintain alone |
| 2026-12 | Debian 13 LXC on Proxmox, Nginx + PHP 8.4, no Docker | Owner's server; Debian 13 ships PHP 8.4 natively |
| 2026-12 | Site language English first | Owner's choice; keep strings translatable |
| 2026-12 | Design = approved SC Tech mockups in `docs/design-reference/` | Owner supplied the exact reference |
| 2026-12 | Production hosting must be VPS/cloud, not shared | Needs Redis, queue worker, cron |
| 2026-12 | Phase 2: SEO fields as columns, not a `seo_meta` table; projects/bots/services in one admin list with tabs; homepage blocks and settings are fixed rows edited in admin (not created/deleted) | Fewer moving parts for a solo owner; enough for the design. Revisit if per-item SEO history or many page types are needed |
| 2026-12 | Phase 4 store: guest checkout (no customer accounts), one product per order, no cart; manual payment (send money + TrxID, admin marks paid) behind a `PaymentProvider` interface; product files as a JSON list on `products` (private disk), no `product_files` / `subscriptions` tables (a subscription is a licence with `expires_at`); orders and licences are super-admin only | Simplest flow that works for a solo owner; the interface lets the Phase 6+ gateway replace manual payment. Revisit for carts, accounts, auto-renewal |
| 2026-12 | Phase 5: security headers added by a global middleware pushed from `SctechServiceProvider` (the scaffold's `bootstrap/app.php` is not tracked in git); Sentry hooked in the same provider and installed only if a DSN is set; Filament app 2FA enabled but optional (`ADMIN_2FA_REQUIRED` to enforce); no CSP yet; firewall/HTTPS scripts are opt-in and untested on a real VPS | Keeps everything in tracked files and avoids locking the owner out. Revisit CSP and enforce 2FA before go-live |
| Pending | Payment model A (merchants use own provider credentials) / B (licensed aggregator) / C (hold funds, needs license) | Decide before Phase 6. Recommendation: A first |
