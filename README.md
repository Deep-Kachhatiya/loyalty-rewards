# BoxBack: Customer Loyalty Rewards System

A loyalty system for a factory that sells products in boxes. Every box has a unique printed code inside the flap. Customers enter the code to earn points and swap points for rewards. The factory owner prints codes, manages rewards and watches for fraud.

## What it does
**Customer:** sign up, enter a box code, see points and history, claim rewards.
**Owner:** print code batches (CSV download), add products and rewards, cancel codes or whole batches, approve or reject claims, see stats, failed tries and suspicious customers, block accounts.

## Tech stack
PHP 8+ (no framework), MySQL/MariaDB via PDO, plain HTML and CSS. Runs on XAMPP.

## Setup
1. Copy the folder into `htdocs` (XAMPP) or any PHP server root. Start Apache and MySQL.
2. Import the database: `mysql -u root < database/schema.sql` (or import `database/schema.sql` in phpMyAdmin).
3. Copy `.env.example` to `.env` and fill in the DB user, password and a long random `APP_PEPPER`.
4. Open `http://localhost/loyalty-rewards/`.

Or without XAMPP: `php -S localhost:8000` in the project folder.

Starter owner login: `owner@factory.test` / `Owner@123`. Change it after first login.

Deployed link: _add yours here if you deploy_

## Tests
`php tests/run_tests.php` builds a throwaway `loyalty_test` database from `schema.sql` and runs 22 checks: code format, one-time use, rate limits, blocked users, 8 simultaneous redeems of one code, and reward claims. Needs a MySQL user allowed to create databases (root on XAMPP). Latest result: **22 passed, 0 failed**.

Manual UI check (done with curl against `php -S`): owner login, batch download, customer sign up, redeem (+10 points), second redeem refused, missing CSRF token refused (400), customer blocked from `/admin/`, anonymous user sent to login. All behaved as expected.

## Folders
`inc/` logic, `admin/` owner pages, `database/schema.sql`, `tests/`, `assets/style.css`.
