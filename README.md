# AgriWatch — DA Price Monitoring Prototype

A mobile-friendly Laravel prototype inspired by the Department of Agriculture Price Monitoring Web Application proposal. It includes database-backed sign-in and account creation, a national dashboard, a searchable price register, field capture, reference-price alerts, regional summaries, and CSV export.

## Run locally

Requirements: PHP 8.3+, Composer, and Node.js 20.19+ or 22.12+.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

On Windows Command Prompt, use `copy .env.example .env` instead of `cp`. Open the URL printed by `php artisan serve`.

The home page opens the sign-in screen. Choose **Create an account** to register your first workspace user; successful sign-in and registration take you to the dashboard. Use **Sign out** in the top navigation to end your session.

The default database is SQLite in `database/database.sqlite`; migrations set up the price, session, cache, and queue tables. The seeder adds clearly labelled illustrative sample prices only when the price table is empty, so re-running `php artisan migrate --seed` will not erase existing observations. Demo prices are not official or live DA prices.

## Included

- Responsive overview with daily sample counts, rice-price history, regional reporting, and SRP/MSRP reference alerts.
- Searchable and filterable commodity price register.
- Validated field capture with an on-device offline draft queue that syncs when connectivity returns.
- CSV download with spreadsheet-formula injection protection.
- Account registration, authenticated sign-in and sign-out, login throttling, and guest-only entry pages.
- SQLite migration and repeatable demo seeder.

## Prototype limitations

This is a user-interface and workflow prototype, not an operational government monitoring system. Public registration lets users create regular prototype accounts; there are no agency identity checks, email verification, role-based access, monitor approvals, photo uploads, live agency/API feeds, authoritative reference-price schedules, official maps, or signed/open-data API. Add verified identities, administrative role assignments, and complete a security/privacy review before using real data or deploying publicly.

Offline drafts are stored in browser local storage on the current device and are not encrypted; do not enter sensitive personal information. To deliberately reset the local database while discarding its contents, back it up and run `php artisan migrate:fresh --seed`. **That command permanently deletes all existing database records.**

## Tests

```bash
php artisan test
```
