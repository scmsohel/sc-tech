# Handoff / current status

_Update this file at the end of every session._

## Status
- **Done:** Phase 0 (planning) and repo foundation: installer, deploy templates, scripts, docs, approved design images.
- **First install:** `install.sh` ran successfully on the owner's LXC (2026-12-19) after fixes. Site loads, `/admin` login works. Installed versions: Laravel 13.48, Filament 5.12, Livewire 4.4, PHP 8.4, Node 20, Tailwind 4, Vite 8.
- **Phase 1 DONE (2026-12-19).** Owner ran it on the LXC and confirmed everything works (login, roles, admin pages, tests, layout). The exact `php artisan test` count was not pasted.
- **Phase 2 (content modules + admin) written and pushed 2026-12-20, running on the owner's LXC.** Owner screenshots (2026-12-20) confirm: Homepage blocks list with toggles, Projects/Bots/Services list with draft + Publish action, footer GitHub link from Settings. Still unconfirmed: `php artisan test` counts, blog publish, media upload, editor role view.
- **Phase 3 (public website) DONE 2026-12-20.** Owner ran it after two fixes: all tests pass and the pages open. Visual check on phone/tablet not reported yet.
- **Phase 4 (Digital Store) DONE 2026-12-20** (owner: store switched on and "working"; he then approved Phase 5). Exact re-run test count after the `auditExcluded` fix and the full purchase/download flow were not explicitly confirmed.
- **Phase 5 (hardening + go-live prep) written 2026-12-20, NOT yet run.** See "Phase 5" section below.
- **Homepage design pass 2026-12-21** (owner: built page did not match the reference). Done: hero badge/emoji, image edge fade, coloured stats + section strip, pastel project cards with round arrow, gift box on the "More Projects" card, payment gateway 3-column banner with default checklist, blog + digital store side by side, testimonial + CTA side by side, footer social chips. See "Homepage design pass" below.
- **Next:** owner runs the Phase 5 checks. Do not start Phase 6 (Payment Core) until he writes "start Phase 6"; payment model A/B/C must be decided first (see DECISIONS).
- **Last updated:** 2026-12-20

## Environment (owner's setup)
- Proxmox **LXC**, Debian 13, 2 cores, 2 GB RAM, 20 GB disk, Nginx, PHP 8.4, MariaDB, Redis. Repo: https://github.com/scmsohel/sc-tech
- Later: moves to a VPS (not shared hosting) when complete.

## What the project is
One central site for the owner's projects, bots, automation, services, blog, docs, a future digital store, and finally a personal Central Payment Gateway whose API other sites (RedRose WiFi, Amar Hisab, client sites) can use. Full original requirement summary: `docs/ARCHITECTURE.md`.

## Homepage design pass (2026-12-21)
Owner compared `docs/design-reference/home-english.png` with the built page. Changes (all blind, never seen rendered):
- Hero: white-pill badge with rocket emojis, bigger heading, `Watch Intro` (play icon) shown only when set in Admin > Homepage > Hero; hero/gateway/gift images use `.img-fade` (radial mask in `app.css`) so their white backgrounds blend in.
- Stats under the hero are REAL counts with coloured icons; the five-item section strip has coloured icons and dividers.
- Project cards: pastel tint per card, image inside a rounded frame, green dot on the state pill, "View Details" with round arrow. "More Projects" card shows `store-gift-box.png`.
- Payment gateway: 3 columns (text, shield image, checklist). If "Extra text" is empty it shows 5 default points (Secure & Reliable, Multiple Payment Methods, Developer Friendly API, Real-time Verification, Detailed Reports): they describe the FUTURE gateway; the block is off by default.
- `latest_blog` renders the `store` block beside it (`x-store-feature`) when both are on; `testimonial` renders the `cta` block beside it when it has a quote. The skipped block is not drawn twice (`home.blade.php`).
- Footer: social links as chips.
- NOT done (needs owner input or new features): real logo (still the "S" square), header dropdown arrows and search icon (no submenus/search exist), star rating and avatar photo in the testimonial, "Stay Updated" newsletter form (needs a subscribers table + mail), Privacy Policy / Terms pages (need the owner's text), footer wave graphic, mockup numbers (50+ projects, 100K users, 99.9% uptime, 4.9/5): fake, replaced by real counts.
- Known data issue: the RedRose WiFi project showed the letter placeholder because its cover image was empty in the owner's database (Filament's image upload drops a `/assets/...` path when the item is saved from the admin). Fix: upload the cover again in Admin.

## Phase 5: written, needs first run (review gate: `sctech:preflight` + a backup/restore test; real go-live happens on the VPS)

### What was built
- **Security:** `SecurityHeaders` middleware (nosniff, frame, referrer, permissions policy, HSTS over https; admin/orders/checkout pages `no-store` + `noindex`), registered globally from `SctechServiceProvider`. Session cookie forced secure when `APP_URL` is https. No CSP yet (documented).
- **2FA:** Filament app authentication (authenticator + recovery codes) on the admin panel with `->profile()`; optional, enforce with `ADMIN_2FA_REQUIRED=true`. Migration `2026_12_22_100000_add_two_factor_columns_to_users.php`; User implements `HasAppAuthentication` + `HasAppAuthenticationRecovery`; secrets are excluded from the audit log.
- **Backups:** `scripts/backup.sh` rewritten (password via temp file, gzip integrity test, 700/600 permissions, `BACKUP_KEEP_DAYS`, optional off-site `BACKUP_RCLONE_REMOTE` / `BACKUP_RSYNC_TARGET`, `last-backup` marker). New `scripts/restore.sh` (asks to type YES). Daily 03:00 cron added by install.sh and update.sh (`/etc/cron.d/sc-tech-backup`).
- **Monitoring:** `/health` JSON endpoint (200/503, no details). Optional Sentry: `ensure-packages.sh` installs `sentry/sentry-laravel` only when `SENTRY_LARAVEL_DSN` is set; reporting is hooked in `SctechServiceProvider` (bootstrap/app.php is not tracked). Daily log files (`LOG_STACK=daily`, 14 days).
- **Server:** nginx template: `server_tokens off`, gzip, long cache for `/build/`, only `index.php` executes PHP, extra headers. `scripts/apply-nginx.sh` (run by update.sh) re-applies it safely (skips if certbot HTTPS config, restores on failed test). `scripts/enable-https.sh` (certbot), `scripts/harden-vps.sh` (ufw + fail2ban + unattended-upgrades, opt-in, VPS only). update.sh runs `php artisan optimize` + `filament:optimize` when `APP_ENV=production`.
- **`php artisan sctech:preflight`:** PASS/WARN/FAIL list (production env, debug off, https URL, key, DB, writable storage, secure cookie, cache driver, recent backup, Sentry, mail, super-admin exists, default admin@sctech.local gone, contact email, store payment number).
- **Docs:** `docs/GO_LIVE.md` (full checklist), README section.
- **Tests:** `tests/Feature/HardeningTest.php` (headers, HSTS only on https, private pages no-store, /health, preflight exit code, 2FA secret encrypted and not in the audit log, admin login + profile pages open).

### First run result (owner, 2026-12-21)
- 66 passed, 1 failed. The failure was a test artefact: tests used the owner's real `APP_URL=https://...` from `.env`, so the request counted as https and HSTS was sent. Fixed by forcing `APP_URL=http://localhost` in `phpunit.xml`. 2FA/profile pages, headers, /health and preflight tests passed.

### Not verified (written blind)
- Filament 5 MFA setup (`multiFactorAuthentication([...], isRequired:)`, `->profile()`, User traits/interfaces) and the `/admin/profile` page. If `/admin/login` or admin pages break after update, this is the first suspect: revert the `->profile()` / `->multiFactorAuthentication(...)` lines in `AdminPanelProvider`.
- `pushMiddleware` from a service provider (the usual pattern, but never run here), Sentry hook, all new shell scripts (`bash -n` only), `enable-https.sh` / `harden-vps.sh` / `apply-nginx.sh` on a real server, `restore.sh`, rclone/rsync off-site copy.
- **Go-live itself is not done**: it needs the VPS, the domain, real content and the owner's decisions (see GO_LIVE.md).

### How the owner checks it (LXC, as root)
1. `git fetch origin && git reset --hard origin/main && ./scripts/update.sh && php artisan test` (update.sh now also applies the nginx file and adds the backup cron).
2. `/admin` still logs in. Open your name > Profile: set up two-factor with an authenticator app, save the recovery codes, sign out and in again.
3. `curl -I http://localhost/ | head -20` (or browser dev tools) shows `X-Content-Type-Options` etc.; `/health` shows `{"status":"ok"}`.
4. `sudo scripts/backup.sh`, then `ls -l /var/backups/sc-tech`. Optional: restore test on a spare machine.
5. `php artisan sctech:preflight` (on the LXC it will rightly show FAILs for non-production settings).

## Phase 4 (done): reference (review gate: owner does one full test purchase)

### What was built
- **Store module** `app/Modules/Store`: models Product, Order, OrderItem, License, Download; `Support/Money` (paisa <-> taka, `৳` format), `Support/Store::enabled()`; `Contracts/PaymentProvider` + `Services/ManualPaymentProvider` (bKash/Nagad/Rocket, a method is offered only if its number is set; bound in `SctechServiceProvider::register`). Migration `2026_12_21_100000_create_store_tables.php`.
- **Flow:** `/store` (closed = "Coming soon" page, product routes 404) -> `/store/{slug}` -> `/store/{slug}/checkout` (name, email, phone, method) -> order created, redirect to `/orders/{token}` (secret link, noindex) -> customer sends money and submits sender number + TrxID -> status `awaiting_verification` -> admin presses **Mark as paid** -> licences created (licence/subscription products), downloads unlocked at `/orders/{token}/download/{n}` (private disk, only paid orders, per-file limit, each download logged). `/orders/track` finds an order by number + email. Free products (price 0) are paid at once. Throttled POST routes.
- **Admin (group "Store"):** Products (editors allowed), Orders (view + Mark as paid / Cancel, badge for payments to check) and Licences (revoke / re-activate): both super-admin only via `OrderPolicy`/`LicensePolicy` (registered in `SctechServiceProvider`). Settings got a `toggle` type and new `store_*` rows (seeded by `SiteDefaultsSeeder`; run by update.sh).
- **Other changes:** homepage `store` block shows the first featured product (title, price, Buy Now) when the store is open; sitemap includes products only when open; `scripts/php-limits.sh` sets PHP upload 64 MB (install.sh + update.sh); audit log never stores customer email/phone/token/licence key.
- **Tests:** `tests/Feature/StoreTest.php` (closed store, listing, checkout in paisa, bad method, TrxID reuse blocked, download rules + limit, licences + expiry, free product, track order, admin access, sitemap).

### First run result (owner, 2026-12-20)
- 7 failed / 53 passed. Cause: `parent::auditExcluded()` in Order/License, but `auditExcluded()` comes from the `Auditable` trait, not a parent class. Fixed by listing the excluded fields directly. Fixed; owner reported the store working afterwards.

### Not verified (written blind)
- Filament 5 resource code for Products/Orders/Licenses (FileUpload on private disk with `getUploadedFileNameForStorageUsing`, Repeater `relationship()` on the Order view page, header/row Actions with `$record`, Toggle setting field with three `value` fields, nav badge) and the `has-checked:` Tailwind classes were never run or seen.
- Big uploads need the PHP limit applied: run `./scripts/update.sh` (it runs `php-limits.sh`).
- Not built on purpose: carts, customer accounts, emails (no mail config yet), auto-renewal, refunds. Say so if the owner asks.

### Review checklist (full test purchase)
1. `git fetch origin && git reset --hard origin/main && ./scripts/update.sh && php artisan test`.
2. Site > Settings: fill your bKash number and switch **Open the digital store** on.
3. Store > Products: add a product with price and a small file, Published.
4. In a private window: `/store` -> product -> Buy Now -> place order -> follow the steps -> enter any sender number and a TrxID.
5. Admin > Store > Orders: the order shows "Payment to verify" (badge). Open it, press Mark as paid.
6. Reload the order page: download link works. Check a licence product shows a key (Store > Licences).
7. Switch the store off again if you do not want to sell yet.

## Phase 3: written, needs first run (review gate: owner sees his admin content on the site, on phone and desktop)

### What was built
- **Routes** (`routes/web.php`): `/`, `/projects` `/bots` `/services` (+ `/{slug}`; one `ShowcaseController`, three prefixes), `/blog` `/blog/{slug}`, `/docs` `/docs/{slug}`, `/store` (coming-soon page until Phase 4), `/contact` (email/phone/social from Admin > Settings, no form yet), `/sitemap.xml`, `/robots.txt` (both dynamic, via `SeoController`). Controllers in `app/Http/Controllers/Site` (plain classes, no base `Controller` because the repo does not track the scaffold one).
- **Homepage** (`home.blade.php` + `resources/views/home/*.blade.php`): one partial per Admin > Homepage block key (hero, featured_projects, gateway, latest_blog, store, testimonial, cta). Order and on/off switch come from the admin; with no blocks in the DB a built-in layout is used. Stats row shows REAL counts (hidden when 0). Category strip links to the sections. Featured = published items, featured first (max 3) + a "More Projects" card. Blog block hidden when there are no articles. Gateway checklist = lines of the block's "Extra text". Testimonial = body (quote) + subheading (name); hidden if body empty. Hero "Watch Intro" button hidden unless both text and link are set; a `#` button link falls back to `/projects` (or `/blog`, `/contact`).
- **Lists** have category filter chips and pagination (12 per page; blog 9). **Detail pages**: cover, badges, rich text, features, gallery, tags, related articles/items; blog has reading time, author, tags, related projects, more articles; docs have a 2-level side menu (folded on phones).
- **Safety:** admin rich text is output through `App\Modules\Content\Support\RichText::html()` (Filament `RichContentRenderer`, sanitises; falls back to escaped text). Only `published()` content is ever shown (drafts and future-dated are 404).
- **SEO:** per-page title/description/canonical/Open Graph/Twitter in `components/layouts/app.blade.php`; admin SEO fields used when filled; JSON-LD `WebSite` (home) and `BlogPosting` (articles); sitemap; robots (Disallow /admin); custom 404.
- **Motion:** fade/slide on scroll (`data-reveal`, IntersectionObserver in `resources/js/app.js`), hero image float, card hover lift, CSS view transitions. All off when the visitor prefers reduced motion. GSAP not used (not needed yet).
- **Nav/footer** now link to real routes; Privacy/Terms links removed until the owner supplies the text (`config/sctech.php` `footer.legal` is empty). New `Sitemap` footer link.
- **Tests:** `tests/Feature/PublicPagesTest.php` (home, lists by type, detail, drafts 404, script stripping, blog, docs, sitemap/robots, static pages, 404).

### First run result (owner, 2026-12-20)
- 13 failed / 35 passed. Causes found and fixed: (1) `<x-icon>` clashed with the blade-ui-kit icon component that Filament installs (renamed to `<x-ui-icon>`); (2) route parameters reach controller methods by POSITION (URI params first, `->defaults()` after), so `show($slug, $type)` must keep that order. Re-run: all tests pass, pages open (owner confirmed).

### Not verified (written blind, no Laravel in the sandbox)
- Blade views were never compiled; `php -l` only checks PHP files. If a page shows an error, paste it.
- Tailwind classes on the new pages not seen visually. Check 375px / 768px / 1280px+.
- `RichContentRenderer::make($html)->toHtml()` with HTML-string content (from Filament 5 docs).
- Existing installs: `SiteDefaultsSeeder` never overwrites, so old blocks keep `#` links; views handle that. To show the hero image the block must have an image (seeded value is used by default).

### How the owner runs it (LXC, as root)
`git fetch origin && git reset --hard origin/main && ./scripts/update.sh && php artisan test`, then `chown -R www-data:www-data storage bootstrap/cache` and hard-refresh.

### Review checklist
1. `/` shows hero, stats, category strip, Featured Projects with the 3 sample items, CTA. Switch a block off in Admin > Homepage and it disappears; reorder and the order changes.
2. `/projects`, `/bots`, `/services`: lists; click a card to open the detail page. A draft item must give 404.
3. Publish a blog post in the admin: it appears in `/blog`, on its own page, and in "Latest Blog" on `/`.
4. Add a Docs page (and a child page): `/docs` and the side menu work.
5. Dark/light toggle works on every page; menu works on phone; nothing overflows sideways at 375px.
6. `/sitemap.xml` and `/robots.txt` open. Submit the sitemap in Google Search Console after launch.

## Phase 2: written, needs first run (review gate: owner publishes content from the admin)

### What was built
- **Tables (3 migrations `2026_12_20_*`):** categories, tags, taggables, showcase_items, articles, article_showcase_item, doc_pages, media, homepage_sections, settings. Details in `docs/ARCHITECTURE.md`.
- **Models** in `app/Modules/Content/Models` (ShowcaseItem, Article, DocPage, Category, Tag, Media, HomepageSection) and `app/Modules/Settings/Models/Setting`. Traits: `HasSlug` (auto unique slug), `Publishable` (draft/published/scheduled, `published()` scope), and Phase 1 `Auditable` on all of them (long text is cut to 300 chars in the log).
- **Admin (Filament) groups:** Content (Projects/Bots/Services with tabs, Blog, Docs), Library (Media, Categories, Tags), Site (Homepage blocks, Settings), System (Users, Audit log). One-click Publish row action. Editors can use everything except Users, Audit log, Settings (`SettingPolicy`, registered in `SctechServiceProvider`).
- **Wired into the site:** hero text/buttons (`/`) come from Site > Homepage; footer text, tagline and social links come from Site > Settings (social column appears only when a link is filled). Everything else on the public site is still Phase 3.
- **Seeders:** `SiteDefaultsSeeder` (settings + 7 homepage blocks; gateway, store, testimonial start hidden because those features do not exist yet; never overwrites edits; run by install.sh and update.sh), `ContentSeeder` (3 sample items using `public/assets/img`; only if no items; install.sh only, owner runs it by hand once on the existing LXC).
- **Tests added:** `ContentModelsTest`, `AdminContentTest`, `HomeTest` extended.

### How the owner runs it (LXC, as root)
```
cd /var/www/sc-tech
git fetch origin && git reset --hard origin/main
./scripts/update.sh
php artisan db:seed --class=ContentSeeder
php artisan test
```

### Review gate checklist for the owner
1. `php artisan test` green.
2. `/admin` menu shows Content, Library, Site, System groups.
3. Projects, Bots & Services lists 3 sample items. Edit one, upload a cover image, save.
4. Add a new bot: title, tagline, Status = Published. Appears in the list as Published.
5. Write a Blog article as Draft, then press the green tick to publish.
6. Site > Homepage > Hero: change the heading, save, reload `/`. Text changes. Untick "Show" and the hero disappears.
7. Site > Settings (super-admin): add a GitHub link, reload `/`: footer shows "Connect With Us".
8. Log in as an editor: no Users / Audit log / Settings in the menu.

### Not verified (written blind again, Filament 5 API from docs)
- Most likely trouble spots: `Section` / `Select::relationship` options in the resources, `ManageRecords` modals (Categories/Tags/Media), the Settings form with two `value` fields shown conditionally, drag-reorder on the Homepage and Projects lists, and the Livewire create tests in `AdminContentTest`. Fix against `vendor/filament` if the LXC shows an error.
- Uploaded images need `php artisan storage:link` (install.sh does it) and a correct `APP_URL` in `.env`, otherwise image links point to the wrong host.
- RichEditor stores HTML. Phase 3 must sanitise before printing it with `{!! !!}`.

## Phase 1: DONE, review gate passed by owner on 2026-12-19

### What was built (all in git)
- **Roles:** Spatie `laravel-permission` (installed by `scripts/ensure-packages.sh`). Roles `super-admin`, `editor`, `customer` (constants on `App\Models\User`). `RolesSeeder` creates them and makes the oldest user super-admin if none exists (so the admin made by `install.sh` keeps access). `User::canAccessPanel()` lets only super-admin and editor into `/admin`. `Gate::before` in `SctechServiceProvider` gives super-admin everything.
- **Admin pages (Filament):** `System > Users` (create/edit users, pick roles, cannot change own roles or delete self) and `System > Audit log` (read-only). Both super-admin only, enforced by `UserPolicy` / `AuditLogPolicy` (Filament honours policies). Editors only see the dashboard until Phase 2 adds content resources.
- **Audit log:** table `audit_logs`, model `AuditLog` (append-only: update/delete are blocked). Trait `App\Models\Concerns\Auditable` logs created/updated/deleted for any model that uses it (User uses it; add to new models in Phase 2). Passwords and tokens are never logged. Login, logout and failed login are logged by listeners in `SctechServiceProvider`. Role changes are logged from the Filament user pages.
- **Design system:** tokens in `resources/css/app.css` (CSS variables + `@theme inline`; names `bg-page`, `bg-surface`, `text-ink`, `text-muted`, `bg-brand`, `text-primary`, `text-accent`, `border-line`, `shadow-soft`, `rounded-card`). Dark mode = `dark` class on `<html>`, saved in localStorage, follows device on first visit, no flash. Font Plus Jakarta Sans via fonts.bunny.net `<link>` (not the Vite fonts plugin, to keep tests simple; self-host later if wanted).
- **Blade components** (`resources/views/components/`): `button`, `card`, `badge`, `section-heading`, `logo` (placeholder "S" square), `theme-toggle`, `site-header`, `site-footer`, layout `x-layouts.app`. Menu and footer links come from `config/sctech.php` (`#` = page not built yet). Mobile menu is an Alpine hamburger.
- **Pages:** `/` is a temporary hero only (full homepage is Phase 3). `/design-system` previews colours/buttons/cards, registered only when `APP_ENV=local`.
- **Tests (PHPUnit, 3 files):** `HomeTest`, `RolesTest`, `AuditLogTest`. They run on in-memory sqlite. `tests/bootstrap.php` forces this so tests can never touch the real MariaDB. Needs `php8.4-sqlite3` (added to `install.sh`; `update.sh` installs it if missing).

### How the owner runs it (LXC, as root)
```
cd /var/www/sc-tech
git fetch origin && git reset --hard origin/main
./scripts/update.sh
php artisan test
```
`reset --hard` is needed because the scaffold files we replaced (User.php, routes/web.php, ...) exist untracked on the LXC. `.env`, `vendor`, `node_modules` are not touched.

### Review gate checklist for the owner
1. `php artisan test` all green.
2. Open `/` on phone and desktop, check dark/light button and the hamburger menu. Open `/design-system`.
3. Log in at `/admin` as the install admin: menu shows System > Users and Audit log.
4. Create an editor user (System > Users). Log in as editor in a private window: dashboard works, Users and Audit log are not visible and the URLs give 403.
5. Create a customer user: login at `/admin` is refused (403).
6. Audit log shows the logins, the user creation and the role changes.

### Notes from the review (code was written blind, then verified by the owner on the LXC)
- Filament 5 form/table API calls (`->components()`, `->recordActions()`, `->saved()`, `Heroicon` enum) were taken from the Filament 4.x docs served by Context7. If the LXC shows a "method does not exist" or "class not found" error in a Filament file, fix it against the installed `vendor/filament` source.
- Tests that open `/admin` pages (RolesTest) are the most likely to need small tweaks.
- Tailwind 4 class names (`bg-linear-to-r`, `size-9`, `bg-brand/10` with `@theme inline`) were not rendered. Check visually.

### Next after the review gate passes
Wait for the owner's OK, then Phase 2 (content modules + Filament resources: projects, bots, services, blog, docs, media, SEO, homepage settings). Remember: new models use `Auditable`, new resources get a policy for editor access.

## Phase 1 plan (original, for reference)
1. Install + login works (done).
2. Spatie roles: super-admin, editor, customer; panel restricted to staff.
3. Audit log.
4. Design system and dark/light toggle.
5. Base layout (nav, footer) responsive.
6. Tests. Review gate: owner logs in, roles work.

## Owner account note
- Install admin was `admin@sctech.local`; the owner changed it to their own email via tinker. Password is not stored anywhere in the repo. Weak test password in use: replace with a long one before any public launch.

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
- 2026-12-20: owner reaches the site as `https://sctech.schome.my.id` (HTTPS proxy in front, proxy IP 192.168.10.81). With `APP_URL=http://...` Filament login did nothing (browser blocked http POST from https page, no server log). Fix: `.env` `APP_URL=https://sctech.schome.my.id` + `TRUSTED_PROXIES=*`; code forces https URLs when APP_URL is https and trusts the proxy (`SctechServiceProvider`, `config/sctech.php`). Also gives the real visitor IP in the audit log.
- Node on the LXC is v20; `concurrently`/`chalk` want 22 (npm EBADENGINE warnings). Harmless: they are dev-only tools, `npm run build` works. Upgrade Node to 22 later if desired.
- `User::canAccessPanel()` is implemented (Phase 1), so `APP_ENV=production` works: staff only. Make sure the first admin has the super-admin role (the seeder does this).
- Do not run `php artisan` as root after install without fixing ownership afterwards (`chown -R www-data:www-data storage bootstrap/cache`), otherwise new log files owned by root cause 500 errors. `scripts/update.sh` already does this.
- Homepage numbers (50+ projects, users, uptime, rating), blog titles, prices and the testimonial in the design images are mock data. Use real data or leave out.
- 3D hero illustrations in the design images are generated art; the owner will supply real image files, otherwise use simple icon illustrations.


## Polish pass (2026-12-21)
- Soft brand glow on page background, gradient primary buttons (`.btn-grad`), card hover glow (`.card-hover`), header shadow on scroll, text-wrap balance, selection/focus/scrollbar styling, gentler reveal animation. All in `resources/css/app.css` + small class changes in components. No content or route changes.
- Still waiting on owner: screenshot check of scale (desktop/mobile 375px), RedRose cover re-upload, latest `php artisan test` tail.

## Editor polish (2026-12-21)
- All admin text editors now use `App\Modules\Content\Support\RichEditorConfig` (full toolbar: H2-H4, lead, bold/italic/underline/strike, highlight, text colour, small, alignment, lists, quote, divider, link, image, table, collapsible, code). Public rendering uses the same colour list (`RichText`) + styles in `.prose-sc`.
- Needs owner check: text colours show on the public page (CSS assumes Filament outputs `--color` style/`.color` class).
- Idea for later (not built): custom blocks (Callout, Button, Video embed), if the owner wants.
- Custom editor blocks added (`app/Modules/Content/Blocks`: Callout box, Button, YouTube video), registered in `RichEditorConfig::blocks()` and used by the public renderer. Output is escaped, button links only http(s)/site paths, video only YouTube (nocookie). Styles `.sc-callout/.sc-btn/.sc-video` in app.css. Test: `tests/Unit/EditorBlocksTest.php`. Needs first run by owner (editor "+" blocks panel, public page look).
