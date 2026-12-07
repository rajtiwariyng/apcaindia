# Testing (verified 2026-12-07)

## What exists
PHPUnit 11. Feature tests in `tests/Feature/Admin/` (`AdminModulesTest`, `AdminWritePathTest`, `BlogAdminTest`) and `tests/Feature/Front/` (`FrontPagesTest`, `RedirectsTest`, `LeadSquaredServiceTest`), plus Laravel's default unit test.
`phpunit.xml` sets SQLite `:memory:`, but the four legacy-DB test classes switch to MySQL in `setUp()` and use the database named by **`TEST_MYSQL_DATABASE` (default `apcaindia_test`)**.

## Test database (one-time setup)
The tests run against a **copy** of the local DB, never the dev DB `apcaindia`, demo or production:
```bash
/c/xampp/mysql/bin/mysql -uroot -e "CREATE DATABASE apcaindia_test CHARACTER SET latin1"
/c/xampp/mysql/bin/mysqldump -uroot --single-transaction apcaindia | /c/xampp/mysql/bin/mysql -uroot apcaindia_test
```
Re-copy when the dev schema/data changes. Each test wraps its work in a transaction that is rolled back (all 28 tables are InnoDB, so writes are undone); `AdminWritePathTest` deletes its uploaded file.

## Current result (2026-12-07)
`php artisan test` → **38 passed, 2 skipped, 0 failed** (183 assertions). Skipped: the two live admin-login checks, which need `SMOKE_ADMIN_EMAIL` / `SMOKE_ADMIN_PASSWORD` in the environment (never commit them).
History: until 2026-12-07 the 29 DB tests failed with `Unknown database 'apca_india'` (name hardcoded in the tests since the initial commit). Fixed by the env-configurable name + test copy above. A one-off run against the dev DB `apcaindia` was done during the fix (backup taken first; exact row counts of all 28 tables identical before/after).

## Not covered by any test
Centre pages (`/bangalore`, `/gurgaon`, `/mumbai`, `/delhi`), header meta output, FAQ page, blog search, `/sitemap.xml`, the importers.

## Manual checks used so far (HTTP)
`/`, `/faq`, `/blog`, `/blog/{slug}`, `/bangalore`, `/gurgaon`, `/mumbai`, `/delhi`, `/apca-alumni` return 200 locally; title/description verified via page source. Known failing routes are listed in [PAGES.md](PAGES.md#known-issues-on-public-pages).

## Rules
Add a regression test for each behaviour change. Report real pass/fail output; never claim a check that was not run.
