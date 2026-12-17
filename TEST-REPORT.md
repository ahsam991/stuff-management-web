# Test Report — Staff & Workforce Management System v1.1.0

Date: 17 December 2026 · PHP 8.3.13 (local) · SQLite driver for local tests (MySQL/MariaDB is the production target on Hostinger)

## Results

| Check | Result |
|---|---|
| `php -l` on every PHP file | **39 files, 0 errors** |
| Database tables created by installer | **72 tables** (v1.0.0: 71, + `break_requests`) |
| Previous v1.0.0 HTTP suite (adapted for geofenced clock) | **44/44 checks passed** |
| New v1.1.0 HTTP checks (geofence, breaks, code, nav, payslips, polish) | **38/38 checks passed** |
| Fresh-extract v1.1.0 ZIP → install demo → new suite re-run | **38/38 checks passed** |
| Preview capture (headless Chromium, real app + demo data) | **101 screens** (77 web, 24 mobile), 0 horizontal overflow, 0 bad HTTP statuses |

## What the new v1.1.0 checks cover

- **Geofence:** demo branch preset to 21 Frith Street, London W1D 4RN (51.51354, -0.13114), 120 m, enabled. Clock-in without GPS blocked; clock-in ~1 km away blocked with distance + allowed radius in the message; clock-in inside OK with distance/accuracy recorded; clock-out outside blocked, inside OK; geofence-disabled branch clocks without GPS.
- **Break approval:** break cannot start without approval; request creates pending + manager notified; pending cannot start; employee self-approve blocked (403); cross-company manager cannot approve (403); manager live board shows pending request + who's working; approval → employee sees "Start break now" → start → clock-out blocked while on break → end records duration, request completed; rejected request cannot start.
- **Manager code:** demo code stored hashed (never shown on branch page); wrong code blocked, 5 failures lock for 10 minutes (correct code also blocked while locked), failures audit-logged; correct code starts break immediately and is audit-logged; manager can change the code from the branch page.
- **Design/polish:** attendance card + location panel on employee dashboard; employee nav excludes Payroll Runs/Items and Salary Structures and direct URLs return 403; top bar shows the page name; filters collapsed by default; employee profile has no expense buttons and shows human labels (Full-time, no internal ID/path fields); payslip numbers globally unique across companies.

## Honest limits (not tested / not included)

- **Live Hostinger + MySQL/MariaDB not tested** — local tests used SQLite with the identical schema definition. First install should be checked on a Hostinger subdomain before selling widely.
- **Real phone GPS not tested** — preview used Chromium's emulated geolocation at 21 Frith St. GPS requires **HTTPS**; indoor accuracy varies, which is why the default radius is 120 m (configurable 25–1000 m per branch).
- **Payroll is not a statutory HMRC PAYE/NI/pension engine** and does not submit RTI. Tax/NI/deductions are manual fields.
- Email password reset uses PHP `mail()` only when `MAIL_ENABLED=1`; real email delivery not tested. SMS/WhatsApp notifications, biometric attendance and native mobile apps are not in v1.1.
- Break-code lockout is per browser session; the code itself is hashed and every attempt is audit-logged.
- No load/performance or penetration testing was performed.
