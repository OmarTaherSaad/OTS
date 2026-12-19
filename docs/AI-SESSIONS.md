# AI session log (handoff)

Distilled record of every Claude Code session on this repo, so the next agent or person can continue.
Raw transcripts are **not** committed: this repo is public and they contain secrets (tokens, headers, server details).
They stay local at `~/.claude/projects/-Users-ots-Documents-Projects-Personal-OTS/*.jsonl`.

Read `AGENTS.md` first for stable facts. This file covers history and open items.

Last updated: 2026-12-19.

## Open items (start here)

1. **DMARC `p=reject`.** DMARC set to `p=quarantine` on 2026-10-03. After ~2 weeks of clean Cloudflare DMARC reports, move to `p=reject`. Due.
2. **Cloudflare leftovers.** Confirm "Block AI bots" toggle is on. `hub.omartahersaad.com` is an unproxied A record exposing an origin IP: delete or proxy if unused. `autoconfig`/`autodiscover` still proxied (only breaks mail-client autosetup).
3. **Composer platform pin.** `composer.json` pins `8.4.25`; server PHP is `8.4.19`. Lower pin to `8.4.19` if a package ever needs > 8.4.19 and the server install fails.

## Sessions

### 2026-10-03 — Spam / scraping protection (DNS + Cloudflare)
- App form already hardened (throttle, reCAPTCHA v3, honeypot, timed token).
- DKIM failing: Hostinger DKIM CNAMEs (`hostingermail-{a,b,c}._domainkey`) were **proxied** in Cloudflare → `dkim=permerror`. Fixed by setting them DNS-only (grey cloud). Gmail then showed `dkim=pass`.
- SPF changed `~all` → `-all`; DMARC `p=none` → `p=quarantine` (Cloudflare DMARC reporting `rua`). DNS lives on Cloudflare; mail on Hostinger.
- Cloudflare: Bot Fight Mode on; rate-limit rule on `POST /contact` (free plan: 3 req / 10 s, block 10 s). Laravel `throttle:3,1` is the real limiter.
- `public/robots.txt` now disallows AI crawlers (`b776574`). Note: Hostinger CDN (`x-hcdn-cache-status`) caches static files independently of Cloudflare; Cloudflare purge alone does not clear it.
- WHOIS already redacted (registrar Cloudflare).

### 2026-10-04 — PHP 8.4 upgrade
- Hostinger switched to PHP 8.4; `composer.json` `config.platform.php` 8.2.33 → 8.4.25 (`ce72321`). 11 tests pass.
- Server deploy failed: Hostinger PHP 8.4 CLI disables `proc_open` via a generated `/opt/alt/php84/link/conf/alt_php.ini` (not shown in hPanel). Only Composer's `post-autoload-dump` script needed it.
- Fix (`c2ed6a2`): `deploy.sh` runs `composer install --no-scripts`, then `artisan package:discover` separately. No security override.

### 2026-10-04 — Pipeline deploy picks wrong PHP
- GitHub Actions runs `deploy.sh` over non-interactive SSH → default older PHP → composer platform check fails.
- Fix (`db52f49`): `deploy.sh` searches for a PHP ≥ 8.4 binary (`/opt/alt/php84/usr/bin/php` confirmed) and runs composer with it.

### 2026-10-04 — Phone input flags (landing contact form)
- Flag overlapped number: Bootstrap `.px-4 !important` beat intl-tel-input padding. Fix in `resources/css/landing.css`: `.landing .iti input[type="tel"] { padding-left: 52px !important }` (`360be26`).
- Desktop flags blurred: dropdown rendered inside form with `backdrop-filter` + transformed `.reveal` parent. Fix in `resources/js/app.js`: `dropdownContainer: document.body` (`897cfe7`). Dropdown now uses default white list on desktop too.
- Local dev gotcha: stale `public/hot` points to a stopped Vite server → unstyled page. Run `npm run dev` or delete `public/hot`.

### 2026-10-04 — Contact form not sending
- `config/mail.php` was Laravel 5 style; Laravel 12 reads `mail.default` → fell back to `log`. Rewritten for Laravel 12: `MAIL_MAILER` selects mailer, `MAIL_DRIVER` kept as fallback so old prod `.env` works (`08cb3f7`, pushed).

### 2026-10-05 — Scheduler / jobs table
- `schedule:run` saying "No scheduled commands are ready" is normal: only `linkedin:sync-experience` daily at 00:00. Check with `php artisan schedule:list`.
- Hostinger cron should use the 8.4 binary: `* * * * * cd ~/public_html && /usr/bin/php8.4 artisan schedule:run >> /dev/null 2>&1`.
- `jobs` backlog: resolved 2026-12-01 (queue → sync). `jobs.created_at` is a unix int; prune with `DB::table('jobs')->where('created_at','<', now()->subYear()->timestamp)->delete()` (preview with `->count()` first).

### 2026-10-16 — Docs
- Added `AGENTS.md` (AI context), `docs/GUIDE.md` (human guide), refreshed `README.md`, `CLAUDE.md` → `@AGENTS.md` (`843f6e4`, not pushed).

### 2026-11-05 — This handoff
- Added this file, committed `.claude/rules/` (shared Claude rules). `.claude/settings.local.json` stays local (gitignored).
- Claude memory dir for this project was empty; nothing else to export.

### 2026-12-01 — Dependabot alerts
- Closed all 7 open alerts (npm, transitive): bumped `overrides` `fast-uri` 3.1.9 and `postcss-selector-parser` 7.1.6; `vue` lock → 3.5.46 (fixes `@vue/server-renderer`). `npm audit fix` also cleared vite, follow-redirects, serialize-javascript (`95b2419`).
- `composer audit` showed Laravel + Symfony 7.4 advisories: `laravel/framework` → 12.74.0, Symfony http-foundation/http-kernel/routing/mailer/mime → 7.4.2x (`469358f`).
- Push first rejected: 5 Dependabot PRs had merged on remote. Rebased, regenerated lockfiles on top. Deployed; both audits clean, 0 open alerts.
- Gotcha: `npm run build` locally rewrites tracked `public/build`; revert it before committing (CI rebuilds).
- Prod queue (old open item 1): `jobs` = 0, `failed_jobs` = 0, no crontab → no worker. Set prod `QUEUE_CONNECTION=sync` + `config:cache` (backup `.env.bak-2026-12-01`). Scheduler also not running (no cron); LinkedIn sync only runs on deploy. Check hPanel cron before adding one.

### 2026-12-01 — Alert overlay, captcha copy, phone validation, flag sprite
- Flash alert (`partials/show-alerts`) was `position:absolute; z-index:1`, rendered before the hero (`z-10`) → hero ate clicks and mousemove (tilt). Now `position:fixed; z-index:1060` in `resources/sass/app.scss`. Close button was Bootstrap 4 `data-dismiss`; now BS5 `btn-close` + `data-bs-dismiss`.
- "Please verify that you are not a robot" replaced (reCAPTCHA v3 is invisible): missing token → "security check didn't load, refresh"; expired `form_ts` → "page open too long, refresh"; low score → "couldn't send, wait a minute". EN + AR.
- Phone "must be a number": form is `novalidate`, so numbers intl-tel-input judged invalid were posted raw (spaces). Rule now regex `^\+?[0-9\s().-]{6,30}$`. `utilsScript` pointed at v8.4.6 utils while the lib is v17.0.16 → now jsDelivr 17.0.16.
- Flags broken on prod only: Hostinger CDN (`x-hcdn`) converts `/build/assets/flags*.png` to webp and shrinks it from 5652×15 to 1600×4 → sprite offsets wrong. Fixed 2026-12-01: Hostinger CDN image optimization turned off in hPanel, then Cloudflare cache purged for both sprite URLs (Cloudflare had cached the webp for 30 days).
- Modal flashed on every load: `x-cloak` was used but no `[x-cloak]{display:none}` rule existed; added to `resources/css/landing.css`.
- Contact form end-to-end (old open item 1): 500 on submit. Cause: `MAIL_PORT=587` with `MAIL_ENCRYPTION=ssl` (→ `smtps`, implicit TLS). Set prod `MAIL_PORT=465`. Live submit now lands in inbox. Admin email showed raw `<hr>`/`<table>`: 4-space indent in markdown template = code block; dedented (`a79bb1d`).

### 2026-12-16 — Landing audit: 20 findings (perf, a11y, contrast), uncommitted
- Critical: project `<img onload>` looped (~150k loads/0.8 s in Chromium) → `this.onload=null;` first. Pricing/hero CTAs now `?subject=...#contact`; `setupAnchorLinks()` in `landing.js` intercepts same-page links (no reload, prefills subject, `pushState`, uses `getElementById`, so odd hrefs cannot throw). Lenis only supplies the scroll.
- Contrast: gradient fills use `brand-700 → accent-700` (>= 5.08:1 with white); `.gradient-text` uses 700 stops on light surfaces, 500 stops in dark mode / `#home` / `#contact`; link text `brand-700`; `ink-400` text → `ink-500`; `dark:ink-500` → `dark:ink-400`; Expert badge `lime-800`.
- A11y: experience tabs follow APG (roving tabindex, arrows/Home/End, id/aria-controls/labelledby); `aria-pressed` on toggles + theme button; lightbox focus move/trap/restore; marquee pause button + alt names from filenames; contact `aria-invalid`/`aria-describedby`/`role=alert` (+ phone error, `forms.js`); typewriter sr-only text.
- Perf: `.reveal` hidden only under `html.js`; blobs lose `will-change`; `gradient-text` no longer animates; sections toggle `data-offscreen` (IntersectionObserver) to pause animations.
- Misc: image width/height, 44px targets, no 10/11px text, `min-h-svh`, "8+ years", single "24 hours" line. "Book a Call" now goes to `#contact` with subject "Discovery call".
- Tests: `tests/Feature/LandingPageTest.php`. Gotcha: a symlinked `vendor/` in a worktree makes `Tests\` and `base_path()` resolve to the main checkout; use `cp -cR` instead.
- Not verified: smooth Lenis scroll (Browser pane throttles rAF) and real-keyboard Tab through the modal; no Playwright installed. Logic checked via JS in the pane.

### 2026-12-19 — Ship-to-post project page
- Added `GET /projects/ship-to-post` (`projects.ship-to-post`), invokable `ShipToPostController`, view `resources/views/projects/ship-to-post.blade.php`, content in `resources/content/ship-to-post.php` (weekly updates edit this file only). Navbar link added; layout meta description now overridable via `@section('meta_description')`.
- Tests: `tests/Feature/ShipToPostPageTest.php`. Local sandbox had PHP 8.3, so `vendor/composer/platform_check.php` was blanked locally (vendor is gitignored).
