# Laravel Starter Pack

A production-ready Laravel application starter for real business systems. It features a clean backend structure, React + TypeScript + Inertia.js frontend, role-based folders, service layer, enum support, API versioning, storage setup, testing workflow, and production-focused documentation.

This starter pack is deployment-neutral. It does not force a specific hosting provider.

Developers may deploy using shared hosting, VPS, Laravel Cloud, Forge, Ploi, Docker, Render, Railway, managed hosting, or a custom company server.

---

## Stack

```
Backend:   Laravel 13
Frontend:  React 19 + TypeScript + Inertia.js 3
Bundler:   Vite
Styling:   Tailwind CSS 4
UI:        Custom reusable components, shadcn/ui-compatible structure, optional ReUI blocks
Testing:   Pest
DTOs:      spatie/laravel-data
Auth/ACL:  Session Auth + Spatie Laravel Permission
Quality:   Laravel Pint, PHPStan/Larastan, Biome, TypeScript strict checking
```

---

## Project Structure

```
my-laravel-project/
│
├── app/
│   ├── Features/
│   │   ├── Auth/
│   │   │   ├── Actions/
│   │   │   ├── Data/
│   │   │   └── Services/
│   │   ├── UserManagement/
│   │   │   ├── Actions/
│   │   │   ├── Data/
│   │   │   ├── Services/
│   │   │   └── Queries/
│   │   ├── Reports/
│   │   ├── Settings/
│   │   └── .gitkeep
│   │
│   ├── Actions/
│   │   └── Shared/
│   │       └── .gitkeep
│   │
│   ├── Services/
│   │   └── Shared/
│   │       └── .gitkeep
│   │
│   ├── Console/
│   │   └── Commands/
│   │       └── .gitkeep
│   │
│   ├── Data/
│   │   ├── UserData.php
│   │   └── .gitkeep
│   │
│   ├── Enums/
│   │   ├── Permission.php
│   │   └── UserStatus.php
│   │
│   ├── Events/
│   │   └── .gitkeep
│   │
│   ├── Exceptions/
│   │   └── .gitkeep
│   │
│   ├── Helpers/
│   │   └── .gitkeep
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── ConfirmablePasswordController.php
│   │   │   │   ├── EmailVerificationNotificationController.php
│   │   │   │   ├── EmailVerificationPromptController.php
│   │   │   │   ├── NewPasswordController.php
│   │   │   │   ├── PasswordController.php
│   │   │   │   ├── PasswordResetLinkController.php
│   │   │   │   ├── RegisteredUserController.php
│   │   │   │   └── VerifyEmailController.php
│   │   │   │
│   │   │   ├── Admin/
│   │   │   │   └── DashboardController.php
│   │   │   │
│   │   │   ├── Staff/
│   │   │   │   └── DashboardController.php
│   │   │   │
│   │   │   ├── Client/
│   │   │   │   └── DashboardController.php
│   │   │   │
│   │   │   └── Controller.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── EnsureUserIsActive.php
│   │   │   └── RedirectIfUnauthorized.php
│   │   │
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   ├── Admin/
│   │   │   ├── Staff/
│   │   │   ├── Client/
│   │   │   └── .gitkeep
│   │   │
│   │   └── Resources/
│   │       └── UserResource.php
│   │
│   ├── Jobs/
│   │   └── .gitkeep
│   │
│   ├── Listeners/
│   │   └── .gitkeep
│   │
│   ├── Mail/
│   │   └── .gitkeep
│   │
│   ├── Models/
│   │   ├── Concerns/
│   │   │   └── .gitkeep
│   │   └── User.php
│   │
│   ├── Notifications/
│   │   └── .gitkeep
│   │
│   ├── Observers/
│   │   └── .gitkeep
│   │
│   ├── Policies/
│   │   └── .gitkeep
│   │
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   │
│   ├── Rules/
│   │   └── .gitkeep
│   │
│   └── Support/
│       ├── Constants/
│       │   └── .gitkeep
│       ├── Traits/
│       │   └── .gitkeep
│       └── .gitkeep
│
├── bootstrap/
│   ├── app.php
│   ├── providers.php
│   └── cache/
│       └── .gitignore
│
├── config/
│   ├── inertia.php
│   └── permission.php
│
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   │
│   ├── migrations/
│   │   ├── 2026_05_17_000001_create_users_table.php
│   │   ├── 2026_05_17_000002_create_cache_table.php
│   │   ├── 2026_05_17_000003_create_jobs_table.php
│   │   ├── 2026_05_17_000004_create_sessions_table.php
│   │   ├── 2026_05_17_000005_create_permission_tables.php
│   │   └── 2026_05_17_000006_create_failed_jobs_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RolePermissionSeeder.php
│       └── UserSeeder.php
│
├── docs/
│   ├── setup.md
│   ├── ui-components.md
│   ├── deployment.md
│   ├── environment.md
│   ├── architecture.md
│   ├── database.md
│   ├── commands.md
│   ├── security.md
│   ├── backups.md
│   ├── monitoring.md
│   ├── api-auth.md
│   ├── queues.md
│   ├── scheduler.md
│   ├── permissions.md
│   ├── coding-standard.md
│   ├── release-checklist.md
│   ├── troubleshooting.md
│   └── patterns/
│       ├── repository.md
│       └── feature-domain.md
│
├── public/
│   ├── assets/
│   │   ├── images/
│   │   ├── icons/
│   │   └── logos/
│   ├── favicon.ico
│   ├── index.php
│   └── robots.txt
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   ├── Components/
│   │   │   ├── ui/          # base reusable primitives (Button, Input, Card, Dialog)
│   │   │   ├── blocks/      # larger composed sections (UserTable, DashboardStats)
│   │   │   ├── common/
│   │   │   ├── forms/
│   │   │   ├── tables/
│   │   │   └── modals/
│   │   │
│   │   ├── Constants/
│   │   │
│   │   ├── Hooks/
│   │   │
│   │   ├── Layouts/
│   │   │   ├── GuestLayout.tsx
│   │   │   ├── AuthenticatedLayout.tsx
│   │   │   ├── AdminLayout.tsx
│   │   │   ├── StaffLayout.tsx
│   │   │   └── ClientLayout.tsx
│   │   │
│   │   ├── Pages/
│   │   │   ├── Auth/
│   │   │   │   ├── ConfirmPassword.tsx
│   │   │   │   ├── ForgotPassword.tsx
│   │   │   │   ├── Login.tsx
│   │   │   │   ├── Register.tsx
│   │   │   │   ├── ResetPassword.tsx
│   │   │   │   └── VerifyEmail.tsx
│   │   │   ├── Dashboard/
│   │   │   ├── Admin/
│   │   │   │   └── Dashboard.tsx
│   │   │   ├── Staff/
│   │   │   │   └── Dashboard.tsx
│   │   │   ├── Client/
│   │   │   │   └── Dashboard.tsx
│   │   │   ├── Errors/
│   │   │   └── Welcome.tsx
│   │   │
│   │   ├── Types/
│   │   │   ├── index.d.ts
│   │   │   ├── inertia.d.ts
│   │   │   ├── models/
│   │   │   │   └── User.ts
│   │   │   └── enums/
│   │   │       ├── Permission.ts
│   │   │       └── UserStatus.ts
│   │   │
│   │   ├── Utils/
│   │   │   ├── cn.ts
│   │   │   └── helpers.ts
│   │   │
│   │   ├── app.tsx
│   │   └── bootstrap.ts
│   │
│   └── views/
│       └── app.blade.php
│
├── routes/
│   ├── api/
│   │   └── v1.php
│   ├── auth.php
│   ├── console.php
│   ├── web.php
│   ├── admin.php
│   ├── staff.php
│   └── client.php
│
├── scripts/
│   ├── build-production.sh
│   ├── release-production.sh
│   └── backup-database-example.sh
│
├── storage/
│   ├── app/
│   │   ├── public/
│   │   │   └── .gitignore
│   │   └── private/
│   │       └── .gitkeep
│   │
│   ├── framework/
│   │   ├── cache/
│   │   │   └── .gitignore
│   │   ├── sessions/
│   │   │   └── .gitignore
│   │   ├── testing/
│   │   │   └── .gitignore
│   │   └── views/
│   │       └── .gitignore
│   │
│   └── logs/
│       └── .gitignore
│
├── tests/
│   ├── Feature/
│   │   ├── Auth/
│   │   │   └── LoginTest.php
│   │   ├── Authorization/
│   │   │   ├── RoleAssignmentTest.php
│   │   │   ├── PermissionGateTest.php
│   │   │   └── InactiveUserTest.php
│   │   ├── Admin/
│   │   │   └── AdminDashboardTest.php
│   │   ├── Staff/
│   │   │   └── StaffDashboardTest.php
│   │   └── Client/
│   │       └── ClientDashboardTest.php
│   │
│   └── Unit/
│       ├── Services/
│       ├── Actions/
│       └── .gitkeep
│
├── .github/
│   └── workflows/
│       └── tests.yml
│
├── .editorconfig
├── .env.example
├── components.json
├── .env.testing
├── .gitattributes
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── phpstan.neon
├── biome.json
├── package.json
├── package-lock.json
├── pest.config.php
├── tsconfig.json
├── README.md
├── CHANGELOG.md
└── vite.config.ts
```

---

## README.md

```md
# Laravel Starter Pack

A production-ready Laravel application starter for real business systems. It features a clean backend structure, React + TypeScript + Inertia.js
frontend, role-based folders, service layer, enum support, storage setup, and testing workflow.

This starter pack is deployment-neutral. It does not force a specific hosting provider.

## Stack

Backend:   Laravel 13
Frontend:  React 19 + TypeScript + Inertia.js 3
Bundler:   Vite
Styling:   Tailwind CSS 4
UI:        Custom reusable components, shadcn/ui-compatible structure, optional ReUI blocks
Testing:   Pest
DTOs:      spatie/laravel-data
Auth/ACL:  Session Auth + Spatie Laravel Permission
Quality:   Laravel Pint, PHPStan/Larastan, Biome, TypeScript strict checking

## Requirements

- PHP 8.3+
- Composer
- Node.js 20.19+ or 22.12+ and npm
- PostgreSQL
- Git

> **Note:** This starter uses Laravel 13 and requires PHP 8.3+. If your hosting provider only supports PHP 8.2, use a Laravel 12-compatible branch instead.

For Windows developers, Laragon is recommended. It includes PHP, PostgreSQL, Node.js, npm, and Git
out of the box.

## Features

- Clean Laravel backend structure
- React + TypeScript + Inertia.js 3 frontend
- Complete Authentication Flow (Login, Register, Forgot password, Reset password, Email verification, Logout, Role-based redirect)
- Role and permission access control using Spatie Laravel Permission
- Role-based folders: Admin, Staff, Client
- Service layer for business logic
- Enum support for statuses backed by database fields
- Typed DTOs via spatie/laravel-data
- TypeScript types mirroring PHP models and enums
- API versioning ready
- Database-backed sessions, cache, and queues
- Storage-ready setup
- Pest testing workflow
- Production-focused documentation (Security, Backups, Monitoring)
- Deployment-neutral documentation

## Quick Start

### 1. Clone the project

```bash
git clone https://github.com/yourusername/my-laravel-project.git
cd my-laravel-project
```

### 2. Install backend dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Create environment file

Windows CMD:
```bash
copy .env.example .env
```

PowerShell:
```bash
Copy-Item .env.example .env
```

Git Bash / Linux / macOS:
```bash
cp .env.example .env
```

### 5. Create database

```sql
CREATE DATABASE my_laravel_project;
```

### 6. Update `.env`

```env
DB_CONNECTION=pgsql
DB_DATABASE=my_laravel_project
DB_USERNAME=postgres
DB_PASSWORD=
```

### 7. Run local setup

Run this only during **first installation**:

```bash
composer setup:local
```

This runs:
- `php artisan key:generate`
- `php artisan storage:link`
- `php artisan migrate --seed`

> **Warning:** Do not rerun `setup:local` after the first setup — it regenerates `APP_KEY`, which will break encrypted data, sessions, and signed URLs. Use `composer reset:local` for a fresh database instead.

### 8. Start Laravel

```bash
php artisan serve
```

### 9. Start Vite

Open another terminal:

```bash
npm run dev
```

Visit: http://127.0.0.1:8000

## Default Test Accounts

After seeding:

```
Admin:   admin@example.com  / password
Staff:   staff@example.com  / password
Client:  client@example.com / password
```

Default users are only seeded in local and testing environments. They are not created in production.

## Useful Commands

```bash
composer clear        # Clear all Laravel cache
composer reset:local  # Fresh migrate with seed
php artisan test      # Run tests with Pest
npm run build         # Build frontend for production
npm run check         # Run Biome checks
npm run check:fix     # Auto-fix frontend issues
npm run typecheck     # Run TypeScript type check
php artisan route:list
```

## Important Notes

- Never commit `.env`
- Never commit `vendor` or `node_modules`
- Never commit uploaded files
- Use `storage/app/public` for public uploads (local/VPS)
- Use `storage/app/private` for private files (local/VPS)
- Use `FILESYSTEM_DISK=public` for local development
- Use `FILESYSTEM_DISK=s3` for Laravel Cloud production
- Never hard-code `public_path('uploads/...')` or raw storage paths — always use Laravel's `Storage` facade
- Generate `APP_KEY` only once per environment
- Do not regenerate `APP_KEY` on every deployment

## Deployment

See `docs/deployment.md` for the general production flow.

This template supports shared hosting, VPS, Laravel Cloud, Forge, Ploi, Docker, Render,
Railway, managed hosting, and custom servers.
```

---

## bootstrap/app.php

```php
<?php

use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api/v1.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        then: function () {
            Route::middleware(['web', 'auth', 'active', 'role:admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', 'auth', 'active', 'role:staff'])
                ->prefix('staff')
                ->name('staff.')
                ->group(base_path('routes/staff.php'));

            Route::middleware(['web', 'auth', 'active', 'role:client'])
                ->prefix('client')
                ->name('client.')
                ->group(base_path('routes/client.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
```

---

## .env.example

```env
APP_NAME="Laravel Starter Pack"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Manila

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=my_laravel_project
DB_USERNAME=postgres
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

CACHE_STORE=database
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=public

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
```

Production example:

```env
APP_NAME="Laravel Starter Pack"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_TIMEZONE=Asia/Manila

DB_CONNECTION=pgsql
DB_HOST=your_database_host
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

FILESYSTEM_DISK=s3

AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket_name
AWS_URL=
```

> **Laravel Cloud:** Use `FILESYSTEM_DISK=s3` (or the disk name from your Laravel Cloud Object Storage configuration). Local filesystems on Laravel Cloud are ephemeral and files may disappear after deployments or replica changes. Install the required package: `composer require league/flysystem-aws-s3-v3 "^3.0" --with-all-dependencies`.
>
> **Local / VPS:** Use `FILESYSTEM_DISK=public`. Files persist on the local filesystem.
>
> **Queue for local development:** `QUEUE_CONNECTION=sync` runs jobs immediately without a separate worker. This is recommended for early local development. When you want realistic queue testing, switch back to `QUEUE_CONNECTION=database` and run `php artisan queue:work` in a separate terminal.

---

## tsconfig.json

```json
{
  "compilerOptions": {
    "target": "ESNext",
    "module": "ESNext",
    "moduleResolution": "bundler",
    "jsx": "react-jsx",
    "strict": true,
    "skipLibCheck": true,
    "paths": {
      "@/*": ["./resources/js/*"]
    }
  },
  "include": ["resources/js"]
}
```

---

## vite.config.ts

```ts
import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import react from '@vitejs/plugin-react'
import inertia from '@inertiajs/vite'
import tailwindcss from '@tailwindcss/vite'
import path from 'path'

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/js/app.tsx'],
      refresh: true,
    }),
    react(),
    tailwindcss(),
    inertia(),
  ],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'resources/js'),
    },
  },
})
```

---

## composer.json Scripts

Add inside the `scripts` section:

```json
{
  "scripts": {
    "setup:local": [
      "@php -r \"file_exists('.env') || copy('.env.example', '.env');\"",
      "@php artisan key:generate --ansi",
      "@php artisan storage:link",
      "@php artisan migrate --seed"
    ],
    "reset:local": [
      "@php artisan migrate:fresh --seed"
    ],
    "clear": [
      "@php artisan optimize:clear"
    ],
    "prod:cache": [
      "@php artisan config:cache",
      "@php artisan route:cache",
      "@php artisan view:cache"
    ],
    "dev": [
      "Composer\\Config::disableProcessTimeout",
      "npx concurrently -c \"#93c5fd,#c4b5fd\" \"php artisan serve\" \"npm run dev\""
    ],
    "lint": "pint",
    "analyse": "phpstan analyse",
    "test": "php artisan test"
  }
}
```

To use the `dev` script, first install `concurrently`:

```bash
npm install -D concurrently
```

Then start local development with a single command:

```bash
composer dev
```

---

## composer.json Require

```json
{
  "require": {
    "php": "^8.3",
    "inertiajs/inertia-laravel": "^3.0",
    "laravel/framework": "^13.0",
    "league/flysystem-aws-s3-v3": "^3.0",
    "spatie/laravel-data": "^4.0",
    "spatie/laravel-permission": "^7.0",
    "tightenco/ziggy": "^2.0"
  },
  "require-dev": {
    "larastan/larastan": "^3.0",
    "laravel/pint": "^1.18",
    "pestphp/pest": "^3.0",
    "pestphp/pest-plugin-laravel": "^3.0"
  }
}
```

If you ever need to regenerate the Inertia v3 config:
```bash
php artisan vendor:publish --provider="Inertia\ServiceProvider" --force
php artisan view:clear
```

---

## package.json Dependencies

```json
{
  "dependencies": {
    "@inertiajs/react": "^3.0.0",
    "class-variance-authority": "^0.7.0",
    "clsx": "^2.0.0",
    "lucide-react": "^0.468.0",
    "react": "^19.2.0",
    "react-dom": "^19.2.0",
    "tailwind-merge": "^3.0.0"
  },
  "devDependencies": {
    "@biomejs/biome": "2.4.15",
    "@inertiajs/vite": "^3.0.0",
    "@types/node": "^20.0",
    "@types/react": "^19.0.0",
    "@types/react-dom": "^19.0.0",
    "@vitejs/plugin-react": "^6.0.2",
    "autoprefixer": "^10.0",
    "laravel-vite-plugin": "^3.1.0",
    "postcss": "^8.0",
    "@tailwindcss/vite": "^4.0",
    "tailwindcss": "^4.0",
    "typescript": "^5.0",
    "vite": "^8.0"
  },
  "scripts": {
    "dev": "vite",
    "build": "vite build",
    "lint": "biome lint resources/js",
    "format": "biome format --write resources/js",
    "check": "biome check resources/js",
    "check:fix": "biome check --write resources/js",
    "typecheck": "tsc --noEmit"
  }
}
```

---

## TypeScript Type Files

### resources/js/Types/enums/Permission.ts

```ts
export enum Permission {
  ViewUsers = 'view users',
  CreateUsers = 'create users',
  EditUsers = 'edit users',
  DeleteUsers = 'delete users',
  ViewReports = 'view reports',
  ManageSettings = 'manage settings',
}
```

### resources/js/Types/enums/UserStatus.ts

```ts
export enum UserStatus {
  Active   = 'active',
  Inactive = 'inactive',
  Banned   = 'banned',
}
```

### resources/js/Types/models/User.ts

```ts
import { UserStatus } from '@/Types/enums/UserStatus'

export interface User {
  id:         number
  name:       string
  email:      string
  status:     UserStatus
  created_at: string
  updated_at: string
}
```

### resources/js/Types/inertia.d.ts

```ts
import { User } from '@/Types/models/User'

export interface PageProps {
  auth: {
    user: User
  }
  flash: {
    success?: string
    error?:   string
  }
}
```

### resources/js/Types/index.d.ts

```ts
export * from './models/User'
export * from './enums/Permission'
export * from './enums/UserStatus'
export * from './inertia'
```

---

## PHP Enum Files

### app/Enums/Permission.php

```php
<?php

namespace App\Enums;

enum Permission: string
{
    case ViewUsers = 'view users';
    case CreateUsers = 'create users';
    case EditUsers = 'edit users';
    case DeleteUsers = 'delete users';
    case ViewReports = 'view reports';
    case ManageSettings = 'manage settings';
}
```

### app/Enums/UserStatus.php

```php
<?php

namespace App\Enums;

enum UserStatus: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Banned   = 'banned';
}
```

---

## app/Data/UserData.php

```php
<?php

namespace App\Data;

use App\Enums\UserStatus;
use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public readonly string     $name,
        public readonly string     $email,
        public readonly UserStatus $status,
    ) {}
}
```

---

## app/Http/Resources/UserResource.php

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'status'     => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
```

---

## Key Entry Files

### resources/js/app.tsx

```tsx
import './bootstrap'
import '../css/app.css'

import { createInertiaApp } from '@inertiajs/react'

createInertiaApp({
  title: (title) => `${title} - ${import.meta.env.VITE_APP_NAME}`,
  pages: {
    path: './Pages',
    extension: '.tsx',
  },
  strictMode: true,
  progress: {
    color: '#4B5563',
  },
})
```

### resources/js/bootstrap.ts

```ts
// resources/js/bootstrap.ts

// Add custom frontend bootstrap code here if needed.
```

### resources/js/Utils/cn.ts

```ts
import { clsx, type ClassValue } from 'clsx'
import { twMerge } from 'tailwind-merge'

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}
```

This utility combines `clsx` and `tailwind-merge` for merging Tailwind classes, commonly used by shadcn/ui and ReUI components.

### components.json

```json
{
  "$schema": "https://ui.shadcn.com/schema.json",
  "style": "default",
  "rsc": false,
  "tsx": true,
  "tailwind": {
    "config": "",
    "css": "resources/css/app.css",
    "baseColor": "slate",
    "cssVariables": true
  },
  "aliases": {
    "components": "@/Components",
    "utils": "@/Utils/cn"
  }
}
```

This configuration enables painless copy-paste of shadcn/ui and ReUI components into your project.

### resources/views/app.blade.php

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @routes
    @viteReactRefresh
    @vite('resources/js/app.tsx')

    <x-inertia::head>
        <title>{{ config('app.name', 'Laravel') }}</title>
    </x-inertia::head>
</head>
<body class="font-sans antialiased">
    <x-inertia::app />
</body>
</html>
```

---

## .gitignore

```gitignore
/vendor
/node_modules

.env
.env.backup
.env.production
.env.local

/public/build
/public/hot
/public/storage

/storage/*.key

/storage/app/public/*
!/storage/app/public/.gitignore

/storage/framework/cache/*
!/storage/framework/cache/.gitignore

/storage/framework/sessions/*
!/storage/framework/sessions/.gitignore

/storage/framework/testing/*
!/storage/framework/testing/.gitignore

/storage/framework/views/*
!/storage/framework/views/.gitignore

/storage/logs/*
!/storage/logs/.gitignore

/bootstrap/cache/*
!/bootstrap/cache/.gitignore

.phpunit.result.cache
npm-debug.log
yarn-error.log
pnpm-debug.log
.DS_Store
Thumbs.db
```

---

## Required Database Migrations

Since session, cache, and queue all use the database driver, include these migrations:

```
2026_05_17_000001_create_users_table.php
2026_05_17_000002_create_cache_table.php
2026_05_17_000003_create_jobs_table.php
2026_05_17_000004_create_sessions_table.php
```

These migrations are already included in the starter pack. You only need to run:

```bash
php artisan migrate
```

If you are rebuilding the starter from a fresh Laravel install, you can generate them manually using:

```bash
php artisan make:session-table
php artisan queue:table
php artisan queue:failed-table
php artisan cache:table
```

The Spatie permission migration is already included as `2026_05_17_000005_create_permission_tables.php`, so no manual vendor publish is required unless you want to regenerate the config or migration.

The failed jobs table migration `2026_05_17_000006_create_failed_jobs_table.php` is also included.

*(This also requires `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, and `role_has_permissions` tables)*

---

## Automated Tests

The starter pack includes essential feature tests for authentication, authorization, and role-based access control.

```
tests/Feature/
├── Auth/LoginTest.php                (Tests role-based login redirects, inactive user blocks)
├── Authorization/
│   ├── RoleAssignmentTest.php        (Tests that users receive the correct Spatie roles)
│   ├── PermissionGateTest.php        (Tests permission middleware and gates)
│   └── InactiveUserTest.php          (Tests inactive/banned user blocks across routes)
├── Admin/AdminDashboardTest.php      (Tests admin access, blocks staff/client)
├── Staff/StaffDashboardTest.php      (Tests staff access, blocks client)
└── Client/ClientDashboardTest.php    (Tests client access)
```

---

## Scripts

### scripts/build-production.sh

```bash
#!/bin/bash

composer install --optimize-autoloader --no-dev

npm ci
npm run build

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### scripts/release-production.sh

```bash
#!/bin/bash

php artisan migrate --force
```

> **VPS / Forge / Ploi:** After deploying, also run `php artisan queue:restart` to reload queue workers.
>
> **Laravel Cloud:** Do not add `queue:restart` here. Laravel Cloud automatically restarts queue workers after each deployment. Cache commands (`config:cache`, `route:cache`, `view:cache`) belong in the build step, not the deploy step.

---

## docs/architecture.md

```md
# Architecture Guide

This starter pack follows a clean, layered Laravel structure.

The goal is to keep controllers small, business logic reusable, and folders easy to navigate.

**Note for beginners:** Use only what you need. Empty folders are guides, not requirements.

## Recommended Flow

```
Route → Controller → Request → Service → Model → Resource or Inertia Response
```

## Controllers

Controllers receive HTTP requests and return responses. Keep them thin.

```
app/Http/Controllers/Admin/DashboardController.php
app/Http/Controllers/Staff/DashboardController.php
app/Http/Controllers/Client/DashboardController.php
```

## Requests

Requests handle validation and authorization.

```
app/Http/Requests/Admin/
app/Http/Requests/Staff/
app/Http/Requests/Client/
```

## Services

Services contain business logic that should not live inside controllers.

- Feature-specific services live inside `app/Features/{Feature}/Services/`.
- Shared infrastructure services live inside `app/Services/Shared/`.

## Actions

Actions are for single-purpose operations that may be reused across features.

- Feature-specific actions live inside `app/Features/{Feature}/Actions/`.
- Shared actions live inside `app/Actions/Shared/`.

Use actions when an operation has clear, discrete steps.

## Data Objects

Data objects pass structured data between layers using `spatie/laravel-data`.

```
app/Data/UserData.php
```

## Enums

Enums store fixed values for statuses and other constants.

```
app/Enums/UserStatus.php
```

**Important:** Keep PHP enums and TypeScript enums in sync manually.
When you add a value to any PHP enum, also update the matching TypeScript enum in `resources/js/Types/enums/`.

(Tip: For larger projects, consider using a package to automatically generate TypeScript types from PHP enums to avoid mismatches.)

## Resources

Resources format JSON responses for API endpoints.

```
app/Http/Resources/UserResource.php
```

## Middleware

Middleware checks requests before they reach the controller.

`EnsureUserIsActive` prevents banned or inactive users from accessing the app:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Enums\UserStatus;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->status !== UserStatus::Active) {
            auth()->logout();

            return redirect()->route('login')
                ->with('error', 'Your account is inactive.');
        }

        return $next($request);
    }
}
```

For general authenticated routes, make sure to include `active`:

```php
Route::get('/dashboard', ...)->middleware(['auth', 'active']);
```

This prevents inactive users from accessing any authenticated page outside the role folders.

## Permission-First Authorization

For real business systems, prefer **permission** checks over role checks.

This starter registers Spatie's `role`, `permission`, and `role_or_permission` middleware aliases in `bootstrap/app.php`.

Example:
```php
Route::middleware(['auth', 'active', 'permission:view users'])->group(function () {
    // user management routes
});
```

Role middleware is acceptable for dashboard routing (e.g., `role:admin`), but always use permission checks for actual business actions. This gives you finer control and prevents tying features to specific role names.

## Repository Pattern

The repository pattern is not included by default.

It is documented in `docs/patterns/repository.md` as an opt-in pattern.

Most Laravel apps do not need it. Eloquent already provides a clean data access layer.
Add repositories when you genuinely need to swap data sources or isolate database logic in a large codebase.
```

---

## docs/environment.md

```md
# Environment Guide

Laravel uses environment variables to separate local, staging, and production settings.

## Local Environment

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Manila

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=my_laravel_project
DB_USERNAME=postgres
DB_PASSWORD=
```

## Production Environment

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_TIMEZONE=Asia/Manila

DB_HOST=your_database_host
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

## Rules

- Never commit the real `.env`
- Commit only `.env.example`
- Generate `APP_KEY` only once per environment
- Do not regenerate `APP_KEY` on every deployment

## Storage

Local or normal server:

```env
FILESYSTEM_DISK=public
```

Cloud or object storage (Laravel Cloud, S3, R2):

```env
FILESYSTEM_DISK=s3
```

### Storage Rules

- Use `FILESYSTEM_DISK=public` for local development.
- Use `FILESYSTEM_DISK=s3` for Laravel Cloud production.
- Never hard-code `public_path('uploads/...')` or raw storage paths.
- Always use Laravel's `Storage` facade so your code works the same locally and in the cloud.

### Upload and Download Example

```php
// Storing an uploaded file (works with both public and s3 disks)
$path = $request->file('document')->store('documents');

Document::create([
    'file_path'     => $path,
    'original_name' => $request->file('document')->getClientOriginalName(),
    'mime_type'     => $request->file('document')->getMimeType(),
    'size'          => $request->file('document')->getSize(),
]);

// Downloading a stored file
return Storage::download($document->file_path, $document->original_name);
```

## Mail

Local development:

```env
MAIL_MAILER=log
```

Production: configure the mail provider selected by your team.

## Timezone

`APP_TIMEZONE` controls how Laravel handles scheduled tasks, timestamps, and logs.

Set it to match the timezone where your application operates. For Philippine-based apps: `Asia/Manila`.
```

---

## docs/deployment.md

```md
# Deployment Guide

This starter pack is deployment-neutral. It does not assume a specific hosting provider.

## Supported Hosting Options

- Shared hosting / cPanel
- VPS
- Laravel Cloud
- Forge
- Ploi
- Railway
- Render
- Docker
- Managed Laravel hosting
- Custom company server

## General Production Flow

1. Clone or upload the project
2. Run `scripts/build-production.sh` (install dependencies, build frontend)
3. Set production environment variables
4. Configure production database
5. Run `scripts/release-production.sh` (migrate, cache config/routes/views)
6. Point web root to `public/`
7. Make `storage` and `bootstrap/cache` writable
8. Configure queue workers if needed
9. Configure scheduler if needed
10. Remove or change default test accounts

## Web Root

Always point the web server document root to the `public/` directory, not the project root.

## Queue Workers

If your application uses queued jobs, ensure you have processes to manage them:

```bash
# Run the worker
php artisan queue:work

# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Restart queue after deployment
php artisan queue:restart
```

Use Supervisor or your hosting provider's process manager to keep the worker running permanently.

## Scheduler

Add this cron entry on the server to run Laravel's scheduler every minute:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Production Checklist

Before going live, verify the following:

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] `APP_KEY` generated once and stored securely
- [ ] HTTPS enabled
- [ ] Queue worker configured and running
- [ ] Scheduler cron entry added
- [ ] Storage linked or cloud disk configured
- [ ] Backups tested and verified
- [ ] Error monitoring configured (Sentry, Flare, etc.)
- [ ] Default seed users disabled or removed
- [ ] File permissions checked (`storage`, `bootstrap/cache` writable)
- [ ] Database migrations reviewed and tested
- [ ] `php artisan optimize:clear` ran after any config changes

## Laravel Cloud Notes

If you deploy to **Laravel Cloud**, the general flow above still applies, but with these differences:

### File Storage

Laravel Cloud filesystems are ephemeral. Local files may disappear after deployments, replica changes, or scaling events. Always use Object Storage for any uploaded files or persistent data.

Set in your Laravel Cloud environment:

```env
FILESYSTEM_DISK=s3
```

Use the disk name from your Laravel Cloud Object Storage configuration (e.g., `s3` or `r2`). Ensure `league/flysystem-aws-s3-v3` is in your `composer.json` require section.

Always use Laravel's `Storage` facade — never hard-code paths like `public_path('uploads/file.pdf')`:

```php
// Storing a file
$path = $request->file('document')->store('documents');

// Downloading a file
return Storage::download($document->file_path, $document->original_name);
```

### Build vs Deploy Commands

On Laravel Cloud, run cache commands during the **build** step, not the deploy step:

**Build commands:**
```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Deploy command:**
```bash
php artisan migrate --force
```

### Queue Workers

Do not use Supervisor on Laravel Cloud. Instead, use the Laravel Cloud dashboard to add queue workers as background processes. For small apps, app cluster background workers are sufficient. For production workloads with real job volume, use Laravel Cloud managed queues.

Do **not** run `php artisan queue:restart` in your deploy command — Laravel Cloud automatically restarts queue workers after each deployment.

### Scheduler

Do not add a manual cron entry. Laravel Cloud has a built-in **Scheduler** toggle in the dashboard. After enabling it, Laravel Cloud automatically runs `schedule:run` every minute.

### Backups

Do not store production backups in `storage/app/private/backups`. The local filesystem is temporary on Laravel Cloud. Use:

- Laravel Cloud's built-in database export feature
- Object Storage as your backup destination
- An external backup service```

---

## docs/patterns/repository.md

```md
# Repository Pattern (Optional)

The repository pattern is not included in the default starter pack.

## When to use it

Use repositories when:

- Your app is large and multiple services access the same database queries
- You need to swap data sources (e.g., Eloquent to an external API)
- You want to isolate and unit test database access independently

## When to skip it

Most Laravel apps do not need repositories. Eloquent is already an abstraction layer.
Adding repositories on a small or medium project adds folders and interfaces without real benefit.

Start without it. Add it when you feel the need.

## Example structure if you add it

```
app/Repositories/
├── Contracts/
│   └── UserRepositoryInterface.php
└── Eloquent/
    └── UserRepository.php
```

Bind the interface in `AppServiceProvider`:

```php
$this->app->bind(UserRepositoryInterface::class, UserRepository::class);
```
```

---

## .github/workflows/tests.yml

```yaml
name: Tests

on:
  push:
    branches: [main, develop]
  pull_request:
    branches: [main, develop]

jobs:
  test:
    runs-on: ubuntu-latest

    services:
      postgres:
        image: postgres:18
        env:
          POSTGRES_DB: test_db
          POSTGRES_USER: postgres
          POSTGRES_PASSWORD: password
        ports:
          - 5432:5432
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 3

    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: pdo_pgsql

      - name: Install Composer dependencies
        run: composer install --no-progress --prefer-dist

      - name: Copy .env
        run: cp .env.example .env

      - name: Generate key
        run: php artisan key:generate

      - name: Install NPM dependencies
        run: npm ci

      - name: Build frontend
        run: npm run build

      - name: Run Laravel Pint
        run: ./vendor/bin/pint --test

      - name: Run PHPStan
        run: ./vendor/bin/phpstan analyse

      - name: Run Biome check
        run: npm run check

      - name: Run TypeScript type check
        run: npm run typecheck

      - name: Run migrations
        run: php artisan migrate
        env:
          APP_ENV: testing
          CACHE_STORE: array
          SESSION_DRIVER: array
          QUEUE_CONNECTION: sync
          DB_CONNECTION: pgsql
          DB_HOST: 127.0.0.1
          DB_PORT: 5432
          DB_DATABASE: test_db
          DB_USERNAME: postgres
          DB_PASSWORD: password

      - name: Run tests
        run: php artisan test
        env:
          APP_ENV: testing
          CACHE_STORE: array
          SESSION_DRIVER: array
          QUEUE_CONNECTION: sync
          DB_CONNECTION: pgsql
          DB_HOST: 127.0.0.1
          DB_PORT: 5432
          DB_DATABASE: test_db
          DB_USERNAME: postgres
          DB_PASSWORD: password
```

---

---

## .env.testing

The starter supports both SQLite (local) and PostgreSQL (CI) testing.

For local testing with SQLite (default):

```bash
php artisan key:generate --env=testing
```

```env
APP_ENV=testing
APP_KEY=
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
CACHE_STORE=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync
MAIL_MAILER=array
```

For CI testing with PostgreSQL, add these overrides in your workflow:

```env
CACHE_STORE=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync
```

---

## Database, Migrations & Models

### database/migrations/create_users_table.php (Addition)

The users table migration MUST include a `status` field. Add it inside the migration's `up()` method:

```php
$table->string('status')->default('active');
```

This field is required because the `User` model casts `status` to `UserStatus::class`, the seeders assign `UserStatus::Active`, and the `EnsureUserIsActive` middleware checks `UserStatus::Active`. Without it, migrations or seeders will fail.

### resources/css/app.css

```css
@import "tailwindcss";

@source "../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php";
@source "../../storage/framework/views/*.php";
@source "../**/*.blade.php";
@source "../**/*.ts";
@source "../**/*.tsx";
```

### app/Models/User.php

Include the `HasRoles` trait and cast the attributes to the corresponding enums:

```php
<?php

namespace App\Models;

use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }
}
```

### database/seeders/RolePermissionSeeder.php

```php
namespace Database\Seeders;

use App\Enums\Permission;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission as SpatiePermission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Permission::cases() as $permission) {
            SpatiePermission::firstOrCreate([
                'name' => $permission->value,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $staff = Role::firstOrCreate([
            'name' => 'staff',
            'guard_name' => 'web',
        ]);

        Role::firstOrCreate([
            'name' => 'client',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions(SpatiePermission::all());
        $staff->syncPermissions([
            Permission::ViewUsers->value,
            Permission::ViewReports->value,
        ]);
    }
}
```

### database/seeders/DatabaseSeeder.php

Ensure default users are only seeded in non-production environments:

```php
$this->call(RolePermissionSeeder::class);

if (app()->environment('local', 'testing')) {
    $this->call(UserSeeder::class);
}
```

### database/seeders/UserSeeder.php

Assign the Spatie role to users:

```php
namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Local/testing accounts only. Never seed these users in production.

        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatus::Active,
        ]);
        $admin->assignRole('admin');

        $staff = User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatus::Active,
        ]);
        $staff->assignRole('staff');

        $client = User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatus::Active,
        ]);
        $client->assignRole('client');
    }
}
```

---

## Authorization & Access Control

This starter uses `spatie/laravel-permission` as the **single source of truth** for roles and permissions.

There is no `users.role` column. Roles are managed entirely through Spatie, which stores them in dedicated tables and integrates with Laravel's Gate system.

Use `$user->hasRole('admin')` for dashboard routing checks if needed, and `$user->can('view users')` for business action authorization.

Define permissions like:
- `view users`
- `create users`
- `edit users`
- `delete users`

This allows for finer control than checking if a user is simply an "Admin" or "Staff".

---

## Working Sample Routes & Controllers

The starter pack includes working examples for:
- `/admin/dashboard`
- `/staff/dashboard`
- `/client/dashboard`

**Controllers Example:** `app/Http/Controllers/Admin/DashboardController.php`
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard');
    }
}
```


### routes/web.php (Health Check)

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
]));
```

This endpoint is useful for uptime monitors, Render/Railway health checks, and production monitoring.

### Role-Based Login Redirect

In `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, add a role-based redirect after login:

```php
$user = $request->user();

return match (true) {
    $user->hasRole('admin') => redirect()->route('admin.dashboard'),
    $user->hasRole('staff') => redirect()->route('staff.dashboard'),
    $user->hasRole('client') => redirect()->route('client.dashboard'),
    default => redirect()->route('dashboard'),
};
```

**React Page Example:** `resources/js/Pages/Admin/Dashboard.tsx`
```tsx
import AdminLayout from '@/Layouts/AdminLayout'

export default function Dashboard() {
  return (
    <AdminLayout>
      <div className="p-6 text-gray-900">Admin Dashboard</div>
    </AdminLayout>
  )
}
```

---

## docs/security.md

```md
# Security Guide

For production environments, ensure you follow these practices:

- Set `APP_DEBUG=false` in production.
- Always use HTTPS.
- Never commit `.env` to version control.
- Change or remove default seed accounts.
- Enforce strong passwords for user accounts.
- Use Laravel Policies and Spatie Permissions for authorization.
- Validate all incoming requests (use Form Requests).
- Rate-limit login endpoints and external APIs.
- Protect private files (`storage/app/private`).
- Configure proper file and folder permissions on your server.
- Use a real mail service, do not expose credentials.
- Set up database backups (see backups.md).
```

---

## docs/backups.md

```md
# Backup and Restore Guide

For real projects, a backup script is not enough. You need a complete restore plan.

### Backup Strategy
- **Database backup:** Daily/Hourly dumps depending on usage.
- **File storage backup:** Sync `storage/app/public` and `private` to an external S3 bucket.
- **Environment backup:** Keep an encrypted copy of production `.env`.
- **Retention policy:** Keep 30 days of daily backups, 12 months of monthly backups.

### Restore Procedure
1. Provision a new database instance.
2. Import the latest `.sql` dump.
3. Sync files back from S3 to `storage/`.
4. Restore the `.env` file.
5. Run `php artisan optimize:clear`.

*Test your restore procedure monthly.*

### Laravel Cloud

On Laravel Cloud, the local filesystem is ephemeral. Do not store production backups in `storage/app/private/backups`. Instead:

- Use Laravel Cloud's built-in **database export** feature for database backups.
- Use **Object Storage** (S3 or R2) for uploaded files and any files that must persist.
- Configure an external backup destination if needed.
```

---

## docs/monitoring.md

```md
# Monitoring and Logging Guide

To keep a production system reliable, use dedicated monitoring tools.

### Recommended Tools
- **Laravel Logs:** Native file-based logging (`storage/logs/laravel.log`).
- **Laravel Pulse:** A free dashboard for health, queues, and performance.
- **Laravel Telescope:** For local debugging only (do not use in production).
- **Sentry / Bugsnag / Flare:** Exception tracking for production environments. This is highly recommended to catch silent failures.
```

---

## docs/api-auth.md

```md
# API Authentication Guide

The starter pack includes API versioning (`routes/api/v1.php`).

- **Inertia Web Apps:** Rely on standard Session Auth. Inertia natively supports session-based authentication out of the box without tokens.
- **Mobile Apps & SPAs:** If you build a separate mobile app or an external SPA, use **Laravel Sanctum**.

*Do not force Sanctum by default unless the starter pack is consumed by external API clients.*
```

---

## docs/ui-components.md

```md
# UI Components Guide

This starter provides a reusable component structure under `resources/js/Components`.

## Structure

```
resources/js/Components/
├── ui/          # base reusable primitives (Button, Input, Card, Dialog, Badge)
├── blocks/      # larger composed sections (UserTable, DashboardStats, FilterBar)
├── common/
├── forms/
├── tables/
└── modals/
```

- `Components/ui` — small reusable primitives you build or copy from any shadcn/ui-compatible source.
- `Components/blocks` — larger composed sections for dashboards, admin pages, and feature UI.

## Shadcn/ui Compatibility

The `ui/` folder structure is compatible with shadcn/ui-style components. You can copy components from any shadcn/ui-based library directly into `Components/ui` and they will work with your existing Tailwind 4 + React setup.

## ReUI (Optional)

[ReUI](https://reui.io/) provides 1000+ free/open-source components and blocks built from shadcn/ui primitives.

ReUI is recommended for faster dashboard, table, form, filter, chart, and admin page development, but it is **not required by default**.

Workflow:
1. Browse ReUI components at https://reui.io
2. Copy the code into `Components/ui` or `Components/blocks`
3. Customize as needed
4. Own the code inside your repo (no locked dependency)

## Guidelines

- Keep `Components/ui` focused on small primitives.
- Use `Components/blocks` for larger dashboard sections.
- Pages should compose layouts and blocks, not contain all UI logic directly.
```

---

## docs/patterns/feature-domain.md

```md
# Feature/Domain Structure (Optional)

While role-based folders are great for routing and UI, real projects grow better by business feature.

As your app scales, consider organizing complex business logic by Feature/Domain instead of lumping it into `app/Services`.

```
app/
├── Features/
│   ├── UserManagement/
│   │   ├── Actions/
│   │   ├── DTOs/
│   │   └── Models/
│   ├── Billing/
│   ├── Reports/
│   └── Notifications/
```

Use role folders for pages and routes, but keep the business logic inside `app/Features/`.
```


---

## phpstan.neon

```neon
includes:
    - vendor/larastan/larastan/extension.neon

parameters:
    paths:
        - app

    level: 5
```

---

## Code Quality Configs

### biome.json

```json
{
  "$schema": "https://biomejs.dev/schemas/2.0.0/schema.json",
  "files": {
    "includes": [
      "resources/js/**/*.ts",
      "resources/js/**/*.tsx",
      "resources/js/**/*.json"
    ],
    "ignoreUnknown": true
  },
  "formatter": {
    "enabled": true,
    "formatWithErrors": false,
    "indentStyle": "space",
    "indentWidth": 2,
    "lineWidth": 100
  },
  "javascript": {
    "formatter": {
      "semicolons": "asNeeded",
      "quoteStyle": "single",
      "trailingCommas": "all"
    }
  },
  "organizeImports": {
    "enabled": true
  },
  "linter": {
    "enabled": true,
    "rules": {
      "recommended": true
    }
  }
}
```

---

## docs/permissions.md

```md
# Permissions and Roles Guide

This starter pack uses `spatie/laravel-permission` as the **single source of truth** for all roles and permissions.

There is no duplicate `users.role` column. Roles and permissions are managed entirely through Spatie's database tables, which integrate directly with Laravel's Gate and authorization system.

### How it works

- Roles (`admin`, `staff`, `client`) are created via seeders and stored in Spatie's `roles` table.
- Permissions (`view users`, `create users`, etc.) are also stored in Spatie's `permissions` table.
- The `User` model uses the `HasRoles` trait, giving you methods like:
  - `$user->hasRole('admin')`
  - `$user->hasAnyRole(['staff', 'admin'])`
  - `$user->can('view users')`

### Rule of thumb

- Use **role middleware** only for high-level route grouping (e.g., admin dashboard). Example: `role:admin`
- Use **permission middleware** for actual business actions. Example: `permission:view users`
- Never create a secondary `role` column on the `users` table. It will introduce a second source of truth that can get out of sync with Spatie.

### Example

- **Admin role** → Accesses the admin dashboard via `role:admin` middleware.
- **Spatie Permissions** → `view users`, `create users` guard what the admin can actually do inside that dashboard.
```

## CHANGELOG.md

```md
# Changelog

## [Unreleased]

### Added
- Initial release of Laravel Starter Pack

### Stack
- Laravel 13
- React 19 + TypeScript
- Inertia.js 3
- Vite
- Tailwind CSS 4
- Pest
- spatie/laravel-data
- Code Quality: Laravel Pint, PHPStan/Larastan, Biome, TypeScript strict mode
```

---

## docs/queues.md

```md
# Queue Guide

Laravel queues allow you to defer time-consuming tasks (sending emails, generating reports, processing imports) so web requests remain fast.

## Configuration

This starter uses the `database` queue driver by default:

```env
QUEUE_CONNECTION=database
```

## Running Workers

### Development

```bash
php artisan queue:work
```

Use `queue:work` in production and `queue:listen` in development if you want code changes to apply without restarting.

### Common Commands

```bash
php artisan queue:work                           # Start a worker
php artisan queue:work --sleep=3 --tries=3      # Sleep 3s between jobs, retry 3 times
php artisan queue:failed                         # List failed jobs
php artisan queue:retry all                      # Retry all failed jobs
php artisan queue:restart                        # Restart workers after deployment
```

## Production

Use Supervisor or your hosting provider's process manager to keep `queue:work` running permanently.

Example Supervisor config:

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/project/storage/logs/worker.log
```

## Failed Jobs

The `database` driver automatically uses the `failed_jobs` table. Ensure it exists:

```bash
php artisan queue:failed-table
php artisan migrate
```

## Tips

- Always dispatch jobs to specific queues when possible (`Queue::pushOn('emails', ...)`).
- Restart workers after every deployment.
- Monitor failed jobs and set up alerts.

## Local Development

For simple local development where you do not want to run a separate worker process, use:

```env
QUEUE_CONNECTION=sync
```

With `sync`, jobs run immediately in the same request instead of being queued. This is simpler for getting started.

For realistic local testing that mirrors production behavior, switch back to:

```env
QUEUE_CONNECTION=database
```

Then run a worker in a separate terminal:

```bash
php artisan queue:work
```

## Laravel Cloud

Do not use Supervisor on Laravel Cloud.

Use the **Laravel Cloud dashboard** to add queue workers as background processes. For small apps, app cluster background workers are sufficient. For production workloads with real job volume, use Laravel Cloud managed queues.

Do **not** run `php artisan queue:restart` manually in deploy commands. Laravel Cloud automatically restarts queue workers after each deployment.
```

---

## docs/scheduler.md

```md
# Scheduler Guide

Laravel's scheduler replaces the need for multiple cron entries with a single cron that runs every minute.

## Cron Entry

Add this to your server's crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Defining Tasks

Open `routes/console.php` or a custom command to define scheduled tasks:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('backup:clean')->daily();
Schedule::command('report:generate')->weekly()->mondays()->at('09:00');
```

## Local Testing

Run the scheduler manually to test tasks:

```bash
php artisan schedule:run
```

For immediate execution without waiting:

```bash
php artisan schedule:work
```

## Production Notes

- Ensure the server cron is active and pointing to the correct project path.
- Log scheduler output if you need to audit task execution.
- Use `withoutOverlapping()` for long-running tasks to prevent duplicate runs.

## Laravel Cloud

Do not add a manual cron entry on Laravel Cloud.

Laravel Cloud has a built-in **Scheduler** toggle in the dashboard. After enabling it, Laravel Cloud automatically runs `schedule:run` every minute. No server access or crontab configuration is needed.
```

---

## docs/coding-standard.md

```md
# Coding Standard Guide

This project follows consistent standards across PHP and TypeScript.

## PHP

- **Laravel Pint** enforces code style. Run `composer lint` before submitting code.
- **PHPStan/Larastan** enforces static analysis at level 5. Run `composer analyse`.
- Prefer type hints, return types, and dependency injection.
- Keep controllers thin; delegate logic to Feature services or shared actions.

## TypeScript

- **Biome** handles formatting and linting. Run `npm run check`.
- Strict mode is enabled. Avoid implicit `any`.
- Use path aliases (`@/Components`, `@/Types`) instead of relative paths when possible.

## General Rules

- One responsibility per class/function.
- Name classes, methods, and variables descriptively.
- Write Pest tests for new features and critical bug fixes.
```

---

## docs/release-checklist.md

```md
# Release Checklist

Use this checklist before every production deployment.

## Pre-Deploy

- [ ] All tests pass (`php artisan test`)
- [ ] Static analysis passes (`composer analyse`)
- [ ] Linting passes (`composer lint` and `npm run check`)
- [ ] TypeScript type check passes (`npm run typecheck`)
- [ ] Code review approved
- [ ] Database migrations tested on a copy of production data
- [ ] Environment variables updated if needed
- [ ] Default/test seed accounts removed or disabled

## Deploy

- [ ] Run `scripts/build-production.sh`
- [ ] Run `scripts/release-production.sh`
- [ ] Restart queue workers if on VPS/Forge/Ploi (`php artisan queue:restart`) — skip on Laravel Cloud, it restarts workers automatically
- [ ] Verify application health and critical user flows
- [ ] Check error monitoring dashboard for new issues

## Post-Deploy

- [ ] Tag the release in Git
- [ ] Notify the team
- [ ] Monitor logs and metrics for 30 minutes
```

---

## docs/troubleshooting.md

```md
# Troubleshooting Guide

Common issues and how to resolve them.

## 500 Errors After Deployment

1. Check `storage/logs/laravel.log`.
2. Ensure `APP_KEY` is set and not regenerated.
3. Run `php artisan optimize:clear`.
4. Verify file permissions on `storage/` and `bootstrap/cache/`.

## Permission Denied on Storage

```bash
chmod -R 775 storage bootstrap/cache
```

On some servers, the web server user is `www-data`. Ensure it owns the files:

```bash
chown -R www-data:www-data storage bootstrap/cache
```

## Assets Not Loading

1. Ensure `npm run build` completed successfully.
2. Check `public/build/` exists.
3. Verify `APP_URL` matches your actual domain.

## Queues Not Processing

1. Confirm the queue worker is running.
2. Check `failed_jobs` table for errors.
3. Restart the worker after code changes.

## Database Connection Errors

1. Verify `.env` database credentials.
2. Ensure the database server is reachable from the app server.
3. Check that the database exists and the user has privileges.

## Inertia "Page Not Found" Errors

1. Ensure page components exist in `resources/js/Pages/`.
2. Check that the controller returns the correct Inertia page name.
3. Verify `@inertiajs/vite` is installed and configured.
```

---

## Local Startup Flow

For a fresh local setup:

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

# Create your MySQL database first
php artisan migrate --seed
php artisan storage:link

php artisan serve
npm run dev
```

Or, if you added the optional `composer dev` script:

```bash
composer dev
```

## Final Recommendation

Use the template, but make these local-development adjustments:

1. **Set `QUEUE_CONNECTION=sync` at first** (already the default in `.env.example`).
2. **Keep `FILESYSTEM_DISK=public` locally** (already the default).
3. **Confirm the users table has the `status` column** (required by the `User` model cast, seeders, and `EnsureUserIsActive` middleware).
4. **Keep Laravel's default `$fillable` and `$hidden` fields in `User.php`** (the example in this file now includes them).
5. **Verify all code snippets in this file are actually applied in the repo files** — the snippets here serve as a blueprint; the actual migration, model, and config files must match.
6. **Add a combined `composer dev` script for easier local startup** (optional, documented above).

After those, the starter pack is ready for development.

---

## Quick Reference Card

```
Local setup:
  composer install && npm install && cp .env.example .env
  composer setup:local
  php artisan serve / npm run dev

Daily workflow:
  composer clear        # Clear all Laravel cache
  composer reset:local  # Fresh migrate with seed
  php artisan test      # Run tests with Pest
  npm run build         # Build frontend for production
  npm run check         # Run Biome checks
  npm run check:fix     # Auto-fix frontend issues
  npm run typecheck     # Run TypeScript type check
  php artisan route:list

Production:
  scripts/build-production.sh   ← install + build
  scripts/release-production.sh ← migrate + cache

TypeScript sync rule:
  When you add a value to any PHP enum, also update the matching TypeScript enum in resources/js/Types/enums/.
```
