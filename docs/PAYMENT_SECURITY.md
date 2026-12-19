# Payment Gateway plan (build in Phases 6-9)

## Regulatory first
Collecting and settling money for other merchants in Bangladesh typically falls under Bangladesh Bank licensing. Check with a lawyer/compliance expert before going live. Models:
- **A. Orchestration gateway (recommended start):** each merchant stores their own bKash/Nagad/etc. credentials; funds go straight to the merchant's provider account. Lowest regulatory risk.
- **B. Licensed aggregator underneath** (SSLCommerz, aamarPay, ShurjoPay...).
- **C. Hold and settle funds yourself:** needs licensing. Not now.
Design so A can grow into B or C.

## Security design
- Merchant API: key id + secret; every request signed HMAC-SHA256 over method + path + timestamp + body hash; +-5 min window and nonce against replay.
- `Idempotency-Key` header and unique (merchant_id, merchant_order_id) prevent duplicate payments.
- State machine: created -> pending -> paid | failed | expired; paid -> refunded | partially_refunded. Invalid transitions blocked in code and DB.
- Never mark paid from a browser redirect. Always verify server-side with the provider and verify provider webhook signatures.
- Outgoing webhooks signed, exponential retry, delivery log, manual resend.
- Provider credentials and webhook secrets encrypted at app level; API secret shown once, stored hashed.
- Card data never touches our server (provider-hosted pages).
- Per-merchant rate limits, optional IP allowlist, HTTPS + HSTS, 2FA, audit log, secrets masked in logs.
- Daily reconciliation job vs provider statements, alerts on mismatch; auto re-check pending payments.
- Refunds: permissioned, amount-limited, double-refund protection, reversal ledger entries.
- Sandbox and live fully separate; live needs approval.
- Provider adapters implement `PaymentProviderInterface` (createPayment, verify, refund, parseWebhook).
