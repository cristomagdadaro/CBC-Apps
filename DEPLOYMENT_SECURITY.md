# OneCBC Portal — Deployment Security Checklist

Companion to the security fixes applied 2026-12-14 (findings 1–9 from the black-box assessment).
Code-level fixes are done; the items below are **server/environment tasks** that cannot be fixed from source.

## 1. Production `.env` (on 192.168.36.10 / the internet deployment)

```ini
APP_ENV=production
APP_DEBUG=false          # Finding #1 — this is THE fix for stack-trace leakage
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
```

After changing: `php artisan config:cache && php artisan route:cache && php artisan view:cache`

> Note: `config:cache` requires **no `env()` calls outside config files** — the
> `app.blade.php` fix in this change set removed the last one I found
> (`LLM_API_KEY` now flows through `config/services.php`).

## 2. Apache (Finding #7 — banner disclosure)

In `httpd.conf` / vhost:
```apache
ServerTokens ProductOnly
ServerSignature Off
```
Currently discloses: `Apache/2.4.67 (Win64) OpenSSL/3.0.15 PHP/8.3.19`.

## 3. PHP (Finding #7)

`php.ini`: `expose_php = Off`
(`X-Powered-By` is now also stripped at the app layer by `SecureHeaders` middleware.)

## 4. LLM API key exposure (Finding #8) — ACTION REQUIRED

`resources/views/app.blade.php` embedded `env('LLM_API_KEY')` as a `data-token`
attribute on a script tag — meaning **the raw key was served to every visitor's
browser** (verified on the deployed server). The code now reads it from config,
but the value itself is still client-visible because the widget needs it.

- **Rotate `LLM_API_KEY` now** — treat the old value as compromised.
- Longer term: have the SproutAI widget authenticate with a **scoped, rate-limited
  public token** (or proxy the call server-side) instead of the master key.

## 5. Guest data exposure (Finding #2) — PRODUCT DECISION

`/api/guest/*` endpoints intentionally serve inventory/transactions/equipment data
to anonymous LAN users (QR check-out flows). Rate limiting already exists
(`RouteServiceProvider` — 90 req/min reads, 20/min writes, 10/min on sensitive
routes). If some of these should require auth, that's a product call — the
`deployment.access` module system is the intended control.

## 6. Content-Security-Policy (Finding #3, partial)

`SecureHeaders` middleware adds nosniff / X-Frame-Options / Referrer-Policy /
Permissions-Policy / HSTS (HTTPS only, no `includeSubDomains` — shared gov domain).
CSP was deliberately not enforced yet: the page loads jsdelivr + Google/Bunny Fonts
and inline scripts. Tune a policy against the real page, then add it in
`app/Http/Middleware/SecureHeaders.php`.

## 7. TLS

The LAN app uses a self-signed certificate (browser privacy error). For the
internet deployment, ensure a trusted cert + HSTS is observed; for LAN, distribute
the CA cert to clients.

## Deploy sequence

1. Pull this source to the server, `composer install --no-dev -o`
2. Update server `.env` per §1, rotate the LLM key per §4
3. `php artisan migrate --force && php artisan config:cache route:cache view:cache`
4. Apache/PHP config per §2–3, restart
5. Re-run the probe suite (see assessment report) to confirm fixes are live