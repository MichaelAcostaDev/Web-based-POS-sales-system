# Architecture Audit

Audit date: 2026-12-31

## Implemented status

The repository now has a conventional PHP MVC foundation, Composer PSR-4 autoloading, a centralized front controller and explicit routes. Supabase Auth REST integration, tenant-aware repositories, PostgreSQL migrations/RLS, transactional purchase/sale inventory updates and an isolated `/demo` have been implemented.

Remote database connectivity is currently blocked by a PostgreSQL password authentication failure for the configured `postgres` user. No migration or demo seed was applied remotely.

The audit is based on the repository snapshot. The implementation must not claim database equivalence until the source MySQL dump is supplied and compared with the actual schema.

## Current modules

| Module | Current implementation | Status |
|---|---|---|
| Authentication | Session login through `ajax/usuarios.php?op=verificar` | AJAX-dependent, incomplete |
| Users | `Usuario` model and `ajax/usuarios.php` | CRUD exists, no tenant isolation |
| Permissions | `Permiso` model and `usuario_permiso` join table | Session permission refresh exists |
| Categories | `Categoria` model and category AJAX/view | CRUD exists |
| Products | `Articulos` model and article AJAX/view | CRUD exists with upload handling |
| Suppliers | `Persona` model and providers view/AJAX | Supplier/customer mixed in persona entity |
| Purchases | `Ingreso` model and purchase AJAX/view | Purchase CRUD/annulment exists |
| Sales | AJAX and view references may exist, but no dedicated sales view/model is confirmed in the snapshot | Must be revalidated |
| Dashboard | Sidebar and AdminLTE assets exist | No dedicated POS dashboard is confirmed |
| Demo | Not present | Missing |

## Current architecture

```text
Browser
  -> PHP view
  -> jQuery AJAX
  -> ajax/*.php switch endpoints
  -> models/*.php
  -> mysqli
  -> MySQL
```

The basic `router.php` only returns static files or sends unknown paths to a 404 view. It does not provide named routes, HTTP method dispatch or middleware.

Views include authentication/authorization helpers and AJAX operations are used for standard CRUD. SQL is embedded in models and repeated with string interpolation.

## Confirmed risks

### Critical

1. Local database credentials are hardcoded in `config/global.php`.
2. SQL is built with interpolated values and is vulnerable to injection if a mysqli-escaping helper is bypassed or misused.
3. There is no CSRF token or origin validation on mutating endpoints.
4. There is no tenant/company concept, so every business query is inherently cross-workspace unsafe.
5. The login flow depends on JavaScript AJAX, and session identifier regeneration is not implemented.
6. Browser-facing AJAX endpoints expose internal operations and `.php` paths.
7. Upload handling accepts broad image types and stores filenames; MIME, dimensions and file ownership require validation.
8. The legacy password verifier accepts SHA-256-derived legacy hashes as well as `password_hash`.

### High

1. There is no centralized error handling or consistent HTTP response behavior.
2. Permission checks are page-based and not consistently applied to API operations.
3. Logout is a GET endpoint.
4. User, category and article names are checked with duplicated SQL.
5. Purchase insertion has no explicit transaction or inventory movement model.
6. Purchase cancellation updates header status but does not show a compensating inventory transaction in the model.
7. Session configuration does not show secure cookie, `HttpOnly`, `SameSite` or session rotation settings.
8. No migration or seed framework exists.

### Medium

1. Personal profile/product assets may remain in `files/`.
2. Third-party dependencies are vendored manually; Composer and PSR-4 autoloading are absent.
3. Multiple DataTables endpoint response shapes are inconsistent.
4. `mysqli` connection state and SQL helpers are global.
5. HTML emitted by AJAX responses uses unescaped model values in some paths.
6. Repository tests and lint/build scripts are absent.

## Existing database concepts

The code indicates these tables or entities:

- `articulo`
- `categoria`
- `detalle_ingreso`
- `detalle_venta`
- `ingreso`
- `permiso`
- `persona`
- `usuario`
- `usuario_permiso`
- `venta`

The supplied workspace does not contain a SQL dump. A schema is therefore not being inferred as fact until a dump is available.

## Target architecture

```text
public/index.php
  -> Router
  -> Middleware (session, CSRF, tenant, authorization)
  -> Controller
  -> Service
  -> Repository
  -> Database abstraction (PDO/Supabase PostgreSQL)
  -> View
```

Implementation targets:

- PSR-4 Composer autoloading
- Lightweight custom router supporting GET/POST/PUT/PATCH/DELETE
- Centralized configuration and environment variables
- Server-rendered HTML forms and PRG redirects
- Controller/service/repository separation
- Tenant-aware queries and PostgreSQL RLS
- Supabase Auth for identity and PHP for application authorization
- Supabase Storage for uploads
- Dedicated migration, seeder and test directories

## Assumptions

1. The application is initially intended for Spanish-speaking users.
2. The existing business concepts should be preserved rather than replaced.
3. No production database or Supabase project may be modified without approval.
4. The MySQL dump must be treated as migration source data only after explicit review.

