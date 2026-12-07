# Testing (verified 2026-12-07)

## What exists
PHPUnit 11. Feature tests in `tests/Feature/Admin/` (`AdminModulesTest`, `AdminWritePathTest`, `BlogAdminTest`) and `tests/Feature/Front/` (`FrontPagesTest`, `RedirectsTest`, `LeadSquaredServiceTest`), plus Laravel's default unit test.
`phpunit.xml` sets SQLite `:memory:`, but the four legacy-DB test classes call `useLocalMysqlDatabase()` (`tests/TestCase.php`) in `setUp()`. It reads `DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD` **from `.env`** (the file is parsed directly, because phpunit.xml overrides `DB_DATABASE`), so tests use the **local database `apcaindia`**. Optional override: `TEST_MYSQL_DATABASE`.

## Safety
Each test wraps its work in a transaction that is rolled back (all 28 legacy tables are InnoDB, so writes are undone); `AdminWritePathTest` deletes its uploaded file. Verified 2026-12-07: exact row counts of all 28 tables identical before/after a full run, no files left in `storage/app/public`. Never point `.env` at demo/production while running tests.

## Current result (2026-12-07)
`php artisan test` → **38 passed, 2 skipped, 0 failed** (183 assertions). Skipped: the two live admin-login checks, which need `SMOKE_ADMIN_EMAIL` / `SMOKE_ADMIN_PASSWORD` in the environment (never commit them).
History: until 2026-12-07 the 29 DB tests failed with `Unknown database 'apca_india'` (name hardcoded in the tests since the initial commit). Fixed: tests now read the DB from `.env`. A separate `apcaindia_test` copy was tried and then dropped (2026-12-07, user decision).

## Not covered by any test
Centre pages (`/bangalore`, `/gurgaon`, `/mumbai`, `/delhi`), header meta output, FAQ page, blog search, `/sitemap.xml`, the importers.

## Manual checks used so far (HTTP)
`/`, `/faq`, `/blog`, `/blog/{slug}`, `/bangalore`, `/gurgaon`, `/mumbai`, `/delhi`, `/apca-alumni` return 200 locally; title/description verified via page source. Known failing routes are listed in [PAGES.md](PAGES.md#known-issues-on-public-pages).

## Rules
Add a regression test for each behaviour change. Report real pass/fail output; never claim a check that was not run.
