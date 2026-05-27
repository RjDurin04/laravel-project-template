# Environment

Local development defaults to PostgreSQL, database-backed sessions/cache, and synchronous queues for a low-friction first run.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=my_laravel_project
DB_USERNAME=postgres
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
```

Production should set `APP_ENV=production`, `APP_DEBUG=false`, a generated `APP_KEY`, real mail credentials, and production database credentials.

For Laravel Cloud, use Object Storage:

```env
FILESYSTEM_DISK=s3
```

Always store and retrieve files through Laravel's `Storage` facade. Do not hard-code `public_path('uploads/...')` or raw `storage/` paths for persistent production files.
