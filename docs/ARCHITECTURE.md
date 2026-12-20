# Architecture

## Shape
Modular monolith (one Laravel app) with strict module boundaries so Payment can be split into its own service later.

```
Nginx -> PHP-FPM -> Laravel
  Public site (Livewire + Blade + Tailwind + Alpine, server-rendered for SEO)
  Admin (Filament, /admin)
  Merchant portal (Filament panel, Phase 7)
  Payment API (/api/v1, separate middleware/rate limits, Phase 6+)
MariaDB (InnoDB)   Redis (cache, queue, sessions)   systemd queue worker + cron scheduler
```

## Modules (`app/Modules/*`)
Content, Store, Identity (auth/RBAC/audit), Payment, Analytics, Settings. Cross-module calls only through interfaces/events.

## Content model
Projects, Bots, Services share a `showcase_items`-style structure (type column) so new kinds are easy. Articles link many-to-many to showcase items. Also: docs, categories, tags (polymorphic), media, seo_meta, homepage_sections, settings.
Each item has its own details page: description, features, screenshots/gallery, status, docs, external/demo/bot link.

**As built in Phase 2** (code in `app/Modules/Content`, `app/Modules/Settings`, admin in `app/Filament/Resources`): tables `showcase_items` (type = project/bot/service), `articles` (+ pivot `article_showcase_item`), `doc_pages` (parent_id tree), `categories` (typed: showcase/article/doc), `tags` + `taggables` (polymorphic), `media`, `homepage_sections` (fixed blocks keyed by `key`), `settings` (key/value). SEO is stored as columns (`seo_title`, `seo_description`, `og_image`) on showcase_items, articles and doc_pages instead of a separate `seo_meta` table: simpler to edit and query. Draft/published/scheduled is the `Publishable` trait (`published()` scope is what the public site must use). Images are either uploaded files on the `public` disk (`/storage/...`) or paths into `public/` that start with `/` (see `MediaUrl`).

## Store tables
**As built in Phase 4** (code in `app/Modules/Store`, admin in `app/Filament/Resources/{Products,Orders,Licenses}`): `products` (price/compare_price in paisa, `kind` download|license|subscription, `files` JSON of private-disk paths, `download_limit`), `orders` (number `SC-XXXXXXXX`, secret `token` for the customer's link, status pending|awaiting_verification|paid|cancelled, payment_method/sender/trx_id, unique method+trx_id), `order_items` (title and price copied at purchase), `licenses` (key, status, `expires_at` = subscription end), `downloads` (log used for the limit). No separate subscriptions or product_files tables. Payment goes through `Contracts\PaymentProvider` (`ManualPaymentProvider` today, bound in `SctechServiceProvider`). Store on/off and payment numbers are settings (`store_*`).

## Payment Core tables (Phase 6+)
merchants, merchant_credentials (key id + hashed secret, sandbox/live), provider_configs (encrypted), payments (ULID, integer paisa, unique merchant+order id, idempotency key), payment_attempts, provider_transactions, refunds, webhook_endpoints, webhook_deliveries, ledger_entries (double entry), reconciliation_runs, settlement_batches. Every payment query is scoped by merchant_id (global scope + tests). Sandbox and live data are separate.

## Other projects
RedRose WiFi, Amar Hisab and others run independently on their own domains/subdomains. This platform only showcases them and (later) serves them payments through the API.

## Non-functional
RBAC, rate limiting, audit trail, automated backups, error monitoring, HTTPS only, 2FA for admin/merchants, Bangla + English fonts, `prefers-reduced-motion` respected.
