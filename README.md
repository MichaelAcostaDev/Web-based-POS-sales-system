# POS Sales System

Traditional server-rendered PHP MVC point-of-sale application for Supabase PostgreSQL and Supabase Auth.

## Architecture

- Front controller and explicit routes: `public/index.php`
- Router: `Router.php`
- Controllers: `controllers/`
- PostgreSQL models: `models/`
- Server-rendered views: `views/`
- Shared services and middleware: `includes/`
- Multi-company schema and RLS: `database/migrations/2026123101_create_pos_schema.sql`
- Public isolated demo: `/demo`

Legacy procedural AJAX endpoints and MySQL implementations have been removed. All application operations use the MVC router and PDO/Supabase infrastructure.

## Requirements

- PHP 8.1+
- Composer 2
- PHP extensions: `curl`, `mbstring`, `openssl`, `pdo_pgsql`, `pgsql`, `session`
- Node.js 20+ and npm

## Verified local setup

```powershell
composer install
npm install
npm run build
Copy-Item .env.example .env
composer run dev
```

Open `http://127.0.0.1:8000/demo`.

Frontend development with automatic rebuild:

```powershell
npm run dev
```

## Environment

The local environment file should live at `includes/.env`. `includes/.env.example` is the reproducible template.

Copy `.env.example` to `.env` and configure public/private credentials separately. `.env` is ignored and must never be committed.

- Public/browser key: `SUPABASE_PUBLISHABLE_KEY` or `SUPABASE_ANON_KEY`
- Auth: `SUPABASE_URL`
- PostgreSQL: `SUPABASE_DB_*`
- Optional server-only: `SUPABASE_SERVICE_ROLE_KEY` or `SUPABASE_SECRET_KEY`
- Optional CA override: `SUPABASE_CA_BUNDLE`
- Optional Storage bucket: `SUPABASE_STORAGE_BUCKET`
- `APP_KEY` is reserved for future application signing/encryption; it is not required by the current POS

The service-role/secret key must remain outside browser code, logs, views and Git. The application currently uses the publishable key plus the authenticated user's access token for Auth and Storage.

Remote database migrations are intentionally not executed automatically. Apply `database/migrations/2026123101_create_pos_schema.sql` through the Supabase SQL editor or an authorized migration process after reviewing the tenant and RLS policies.

## Supabase security

Supabase Auth access tokens are verified through the Auth `/auth/v1/user` endpoint before creating a PHP session. Tenant operations require `current_company_id` derived from the membership table. Controllers and models do not trust a company ID from the browser. RLS policies protect PostgreSQL access for authenticated Supabase users.

The demo uses fixed fictional data and never accesses real company records.

## Supabase Storage
Product uploads are implemented in `Models\SupabaseStorage` and the product controller. The server validates JPEG, PNG and WebP, 5 MB maximum, and stores tenant-scoped object paths in `products.image_path`. A real bucket and Storage policies must exist in Supabase before uploads can succeed. The legacy `files/` directory has no code references and is not used by NPM/Gulp or Storage.

## AdminLTE

AdminLTE 3 and Font Awesome assets are managed through npm/Gulp and served from `public/dist` and `public/plugins`.

## Credits

Developed by Michael Acosta.

- GitHub: https://github.com/MichaelAcostaDev
- LinkedIn: https://www.linkedin.com/in/michael-acosta-dev/

