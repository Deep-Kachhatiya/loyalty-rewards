# AI Log

Tool: Claude (chat). The entries below are from the build session. Add your own prompts and edits where you changed direction, and be ready to explain every one.

| # | Prompt / interaction | What the AI did | Outcome |
|---|---|---|---|
| 1 | Brief pasted, asked for a zip with only the required items, a schema limited to what the UI needs, and a unique look | Chose PHP/MySQL (my earlier preference), proposed printed-code proof, hashed codes, atomic redeem | Accepted. Dropped extras like email and expiry. |
| 2 | "Make fraud prevention real, not just a check in PHP" | Used one `UPDATE ... WHERE status='unused'` plus a per-account and per-IP limit | Accepted. Verified with an 8-process race test. |
| 3 | Design direction | Rejected a cream-and-terracotta default; built a packing-line look (hazard tape, die-cut code label, stamped points seal) | Accepted. The code label is the one bold element. |
| 4 | **AI was wrong:** `require_login()` first redirected to absolute paths like `/admin/` | Noticed while reviewing for XAMPP, where the app lives in a subfolder like `/loyalty-rewards/`, so those links would 404 | Fixed: redirects now take a relative `$base` prefix, admin pages pass `../`. |
| 5 | **AI was wrong:** test harness set `DB_NAME` before loading `.env`, but `bootstrap.php` overwrote it; it also called `session_start()` in CLI | Spotted before running: tests would have wiped the real database | Fixed: `.env` values no longer override existing ones (`??=`), `session_start()` skipped in CLI, tests use a separate `loyalty_test` database. |
| 6 | **AI was wrong:** started MariaDB in a background process that died between commands; tests failed with "Connection refused" | Checked `pgrep` and the socket, found the server was gone | Fixed by restarting the server in the same step as the test run. 22/22 tests then passed. |
| 7 | Smoke test of the web pages | Ran owner login, batch download, sign up, redeem, reuse, CSRF and role checks through curl | All behaved as expected. |
