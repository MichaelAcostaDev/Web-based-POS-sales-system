# POS Architecture and Supabase Audit

Audit date: 2027-01-01

## Verified state

- PHP MVC front controller: `public/index.php`
- Explicit GET/POST routing: `Router.php`
- PSR-4 Composer autoloading: `composer.json`
- Supabase PostgreSQL: real PDO connection verified as `DB_OK 1`
- Supabase Auth HTTPS: publishable-key settings endpoint verified as HTTP 200
- PHP CA bundle: `openssl.cafile` and `curl.cainfo` point to `C:/php/extras/ssl/cacert.pem`
- Legacy `ajax/`, MySQL configuration and test directories removed
- AdminLTE 3 and Font Awesome assets rebuilt through npm/Gulp
- Internal and demo views share the AdminLTE layout in `views/layouts/app.php`

## SSL resolution

The local PHP configuration had neither `openssl.cafile` nor `curl.cainfo`. OpenSSL and cURL are enabled, but PHP had no explicit trusted CA bundle. A current Mozilla CA bundle was installed at `C:/php/extras/ssl/cacert.pem`, and `C:/php/php.ini` now sets both directives.

TLS verification remains enabled. No application code disables certificate verification.

## Supabase variables

Required:

- `SUPABASE_URL`
- `SUPABASE_PUBLISHABLE_KEY` or `SUPABASE_ANON_KEY`
- `SUPABASE_DB_HOST`
- `SUPABASE_DB_USERNAME`
- `SUPABASE_DB_PASSWORD`

Optional:

- `SUPABASE_ANON_KEY`
- `SUPABASE_STORAGE_BUCKET`
- `SUPABASE_CA_BUNDLE`
- `SUPABASE_SERVICE_ROLE_KEY` or `SUPABASE_SECRET_KEY`
- `APP_KEY`

`APP_KEY` is not required by the current implementation and is not a Supabase key. The publishable key is public and identifies the Supabase project for Auth/Storage REST calls. User access tokens are verified through Supabase Auth before PHP session creation.

Privileged keys must stay server-only. The application does not require or use a service-role key for normal requests.

## PostgreSQL and RLS

The schema is defined in `database/migrations/2026123101_create_pos_schema.sql`. Models use tenant-scoped PDO queries. RLS is enabled for companies, memberships and business tables. The migration was not executed against a remote database.

User and company consistency for test accounts has not been verified without a Supabase service-key or dashboard access.

## Storage

Product image uploads use the authenticated Supabase access token and the configured `pos-files` bucket. Validation allows JPEG, PNG and WebP up to 5 MB. Upload paths are tenant-scoped:

`companies/{company_id}/products/{random}.{extension}`

The bucket and Storage RLS policies are external configuration and have not been created or tested in the remote project.

## files/ directory

No PHP, JavaScript, Gulp or NPM file references `files/`. The remaining directory contained only legacy uploaded profile/product photographs. It was removed after confirming no code dependencies.

Files are not stored locally. Permanent product files are intended to use Supabase Storage and `products.image_path`.

## Test accounts

The repository has no service-role credential or dashboard session available to verify:

- whether Supabase Auth contains the supplied test identities
- internal membership rows
- company association
- roles and permissions

No password or credential was written to repository files or commit output.
