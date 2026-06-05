# Laravel React Business Template

A production-ready Laravel 13 starter for real business systems. It uses React 19, TypeScript, Inertia 3, Tailwind CSS 4, Fortify authentication, role-based dashboards, Spatie permissions, typed DTOs, API versioning, Pest/PHPUnit tests, Larastan, and Laravel Cloud-aware deployment notes.

## Requirements

- PHP 8.4+
- Composer
- Node.js 20.19+ and npm
- PostgreSQL for local development
- Git

## Quick Start

```bash
composer install
npm install
copy .env.example .env
```

Create your local PostgreSQL database:

```sql
CREATE DATABASE my_laravel_project;
```

Update `.env` with your database credentials, then run the first-time local setup:

```bash
composer setup:local
composer dev
```

Visit `http://localhost:8000`.

## Default Local Accounts

These are seeded only for `local` and `testing` environments:

```text
Admin:  admin@example.com  / password
Staff:  staff@example.com  / password
Client: client@example.com / password
```

## Useful Commands

```bash
composer clear
composer reset:local
composer lint
composer analyse
php artisan test
npm run build
npm run check
npm run typecheck
```

## Laravel Cloud Notes

Use Cloud Object Storage for uploaded files and persistent generated files. Set `FILESYSTEM_DISK=s3` or the disk name from your Laravel Cloud Object Storage configuration. Do not rely on local storage for uploads in production.

Run cache commands during the build step and run only migrations during deploy:

```bash
# build
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache

# deploy
php artisan migrate --force
```

Configure queue workers and the scheduler in the Laravel Cloud dashboard. Do not add Supervisor, manual crontab entries, or `php artisan queue:restart` to Cloud deploy commands.

See the `docs/` directory for environment, deployment, queue, scheduler, security, backup, and architecture notes.

Authentication rules and project auth defaults live in `docs/authentication.md`.
