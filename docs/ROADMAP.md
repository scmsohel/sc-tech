# Roadmap (Payment Gateway last, by owner's decision)

| Phase | Work | Review gate |
|---|---|---|
| 0 | Planning, repo, installer, docs | Owner approval (done) |
| 1 | Auth, roles (RBAC), audit log, design system, base layout | Login + role test |
| 2 | Content modules + Filament admin: Projects, Bots, Services, Blog, Docs, Categories/Tags, Media, SEO, Homepage content, Settings | Owner publishes content from admin |
| 3 | Public website to match design: dark/light, animations (Alpine/CSS, GSAP only for hero/scroll), SEO, performance, responsive | Lighthouse + mobile review |
| 4 | Digital Store (products, orders, licenses, secure downloads, subscriptions). Starts disabled/"Coming soon". Manual payment (send-money + TrxID, admin verifies) until gateway exists | Flow test |
| 5 | Platform hardening: backups, monitoring (Sentry), security review, HTTPS, **go-live on VPS** | Go-live checklist |
| 6 | Payment Core: merchants, API keys, payment API, state machine, ledger. Sandbox + mock provider | Security + idempotency tests |
| 7 | Hosted checkout, webhooks, verify/status API, merchant portal, API docs | End-to-end from a test site |
| 8 | First real provider adapter, refunds, reconciliation | Provider sandbox test |
| 9 | Payment hardening: pen test, compliance checklist, live mode | Final go-live |

Rule: never start the next phase without the owner's approval.
