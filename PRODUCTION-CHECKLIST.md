# Production deployment checklist

This is a starting checklist, not a guarantee of production-readiness. See the
"Known gaps" section at the bottom for what this pass deliberately did not cover.

## 1. Environment

- [ ] Copy `.env.production.example` to `.env` on the production server and fill in every `REPLACE_WITH_*` placeholder.
- [ ] Run `php artisan key:generate --force` once, on the server, if `APP_KEY` is still blank. Never copy the dev `.env`'s key.
- [ ] Confirm `APP_ENV=production` and `APP_DEBUG=false` — verify by triggering a 404/500 and confirming no stack trace, SQL, or file paths are shown.
- [ ] Confirm the domain is served over HTTPS before enabling `SESSION_SECURE_COOKIE=true` — with it on and no HTTPS, no one can log in (cookie won't be sent over plain HTTP).

## 2. Application bootstrap

```
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link   # not currently required by any feature, but standard practice
```

Re-run `config:cache`/`route:cache`/`view:cache` after every subsequent deploy — stale cached config/routes are a common source of "it worked on staging" bugs.

## 3. File permissions

- `storage/` and `bootstrap/cache/` must be writable by the web server user (logs, sessions, cached views, and the berita-acara-sidang photo uploads under `storage/app/berita_acara/` all write here).

## 4. Database

- The dev database (`portal_laravel`) contains ~40 legacy tables imported directly from the old system's SQL dump — most have **no Laravel migration**, only a subset created this session do (Eloquent models wrap the rest directly). Migrating production data means restoring the legacy schema + data dump first, then layering this session's new tables/columns on top via `php artisan migrate`.
- Back up the database before every deploy that includes a migration. None of this session's migrations are destructive, but this should be standing practice regardless.
- `dompdf` (Komprehensif PDF reports) and `simple-qrcode` (ijazah/SKPI QR codes) need PHP's `gd` and `mbstring` extensions — standard on most hosts, but confirm before first deploy.

## 5. Version control

- This repository had **no git history at all** before this pass — `git init` + an initial commit were added as part of this work. Treat every deploy from here forward as a tagged/branched release, not a folder copy, so a bad deploy can be rolled back.

## 6. Security posture (see this session's audit findings for detail)

- Login (`POST /login`) is now rate-limited (`throttle:5,1`) across all three guards (mahasiswa/dosen/karyawan).
- `Mhsw`/`Dosen` passwords remain raw MD5 (legacy compatibility — already documented in those models). This was **not** changed in this pass because re-hashing would invalidate every existing account's password on cutover. Decide separately whether/when to migrate to bcrypt (e.g., transparently re-hash on next successful login).
- Full findings from the security-audit pass are in this session's conversation — nothing found required more than the login throttle fix; the rest were verified already-correct.

## 7. Testing

- A starter test suite exists under `tests/Feature/` covering the highest-risk paths from this session's own manual testing (auth, presensi gating, KRS registration guards, batch KRS, wisuda validation, mahasiswa pindahan, cross-guard authorization). Run with `php artisan test`.
- Tests run against the **real MySQL connection** (see `phpunit.xml`), not SQLite — most tables have no migrations to run against an in-memory DB. Each test wraps its writes in a transaction (`DatabaseTransactions`) that rolls back automatically.
- **Important exception**: `karyawan`, `mkpaket`, `wisudaprasyarat`, and `presensi` use the **MyISAM** storage engine (a legacy-era default), which has no transaction support at all — writes to these four tables do **not** roll back automatically. `tests/TestCase.php` compensates by deleting `TST`-prefixed rows from these tables at the start and end of every test. If a future test creates fixtures in a new MyISAM table, extend `cleanUpNonTransactionalTestData()` there rather than assuming `DatabaseTransactions` covers it — check `SELECT ENGINE FROM information_schema.TABLES` for any new table before trusting rollback for it.
- **This is a starting suite (23 tests), not full coverage** of the ~50 features built this session. Add a test for each new feature going forward rather than treating this as a one-time catch-up.

## Known gaps not addressed in this pass

- No load/performance testing (Batch KRS, for example, was only manually tested with 2 students — a real cohort could be hundreds).
- No CI pipeline (tests must be run manually for now).
- No error-monitoring/alerting integration (e.g. Sentry) — currently just Laravel's file log.
- Matrikulasi module was rebuilt from the DB schema alone (legacy source was ionCube-encoded/unreadable) — needs validation against real staff workflows, not just this session's synthetic tests.
- Finance/billing (Midtrans integration) and testing/quiz infrastructure (deferred to a future LMS project) remain explicitly out of scope.
