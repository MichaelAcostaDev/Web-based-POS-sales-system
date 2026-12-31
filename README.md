# POS Sales System

A server-rendered, conventional PHP MVC point-of-sale application with Supabase Auth and PostgreSQL support.

## Implemented

- Centralized front controller and GET/POST router
- PSR-4 Composer autoloading
- Secure session configuration and CSRF protection
- Supabase Auth login, registration, email verification flow and password recovery
- Multi-tenant PostgreSQL schema and Row Level Security policies
- Categories and products
- Purchases and sales with atomic inventory updates
- Tenant-scoped business queries
- Public, read-only `/demo` experience
- Health endpoint at `/health`
- Vercel-compatible PHP front-controller configuration

## Local setup

```powershell
composer install
Copy-Item .env.example .env
php -S 127.0.0.1:8000 public/router.php
```

Open `http://127.0.0.1:8000/demo`.

Configure `.env` using `.env.example`. Required database variables are `SUPABASE_DB_HOST`, `SUPABASE_DB_PORT`, `SUPABASE_DB_DATABASE`, `SUPABASE_DB_USERNAME` and `SUPABASE_DB_PASSWORD`.

## Supabase

The publishable key is used for browser-safe Supabase Auth communication. The service-role/secret key must never be included in client code or views.

Database migration:

```powershell
php scripts/check-db.php
php scripts/migrate.php
```

The migration script is intentionally not auto-run. It must only be run after database credentials are verified. Apply `database/seeders/demo.sql` only to a dedicated demo database/project.

## PostgreSQL tenant security

Tenant identity is established with Supabase Auth user IDs and memberships. Repositories require `company_id`; RLS policies restrict authenticated access to companies where the user has a membership. The service-role key must not be used in normal application requests.

## Testing

```powershell
php vendor/bin/phpunit --configuration phpunit.xml --testdox
composer validate --no-check-publish
```

For a full syntax pass:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Deployment

The included `vercel.json` and `api/index.php` route requests through `public/index.php`. Set the `.env` variables as platform environment variables. No real database migration or remote deployment is claimed until credentials and deployment are verified.

