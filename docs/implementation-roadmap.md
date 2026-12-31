# Implementation Roadmap

## Actual status

- Foundation: complete and locally verified
- Supabase Auth integration: implemented; remote login not marked verified until live credential testing
- PostgreSQL migration and RLS: implemented; remote migration blocked by password authentication
- Categories/products: implemented
- Purchases/sales/inventory: implemented with transactions
- Public demo: implemented locally
- Deployment configuration: present; remote deployment not claimed

This roadmap is driven by the repository audit. It is sequential and intentionally avoids destructive database or production operations.

## Phase 1 — Audit

Deliverables:

- Architecture inventory
- Security and maintainability findings
- Target structure
- Incremental migration plan

Status: complete for the inspected workspace.

## Phase 2 — Foundation

1. Add Composer and PSR-4 autoloading.
2. Add `public/index.php` front controller.
3. Replace the static router with method-aware routing.
4. Add `.env` loading and configuration classes.
5. Introduce PDO/PostgreSQL abstractions with parameter binding.
6. Add secure session configuration.
7. Add CSRF middleware and flash messages.
8. Add centralized exception and HTTP error handling.
9. Preserve AdminLTE while removing direct `.php` view exposure.

Exit criteria:

- Clean URLs work.
- Authenticated routes use middleware.
- Mutating routes reject missing/invalid CSRF tokens.
- SQL no longer exists in views.

## Phase 3 — Authentication

1. Replace AJAX login with `POST /login`.
2. Integrate Supabase Auth server-side.
3. Regenerate session IDs after login.
4. Implement logout via `POST`.
5. Implement secure registration and verification.
6. Implement password recovery and remember-me only with audited security controls.

Exit criteria:

- No standard auth operation is implemented by AJAX.
- A login test and logout test pass.
- Privileged Supabase credentials never reach the browser.

## Phase 4 — Multi-tenancy

1. Create companies, memberships, roles and invitations in PostgreSQL.
2. Resolve the current tenant through middleware.
3. Validate membership before any tenant-scoped route.
4. Apply tenant predicates in repositories.
5. Add PostgreSQL RLS and server-side authorization.
6. Support multiple memberships if the UI and domain model permit it.

Exit criteria:

- Cross-company record access is rejected in tests.
- Directly submitted foreign IDs cannot escape the tenant.

## Phase 5 — MySQL migration and business modules

1. Obtain and review the source MySQL dump.
2. Map legacy tables and constraints to PostgreSQL.
3. Create versioned migrations for tables, IDs, monetary values and timestamps.
4. Add inventory movements and transaction-safe purchase/sale operations.
5. Migrate categories, products, suppliers, customers, purchases, sales and reports.
6. Replace AJAX CRUD with controllers and HTML forms.

Exit criteria:

- Migration is reproducible.
- Data loss or transformation decisions are documented.
- Purchase/sale stock changes remain atomic.

## Phase 6 — Invitations and email

1. Implement hashed, expiring, single-use invitation tokens.
2. Integrate Supabase Auth email verification.
3. Implement invitation acceptance and account activation.
4. Add application notification email through Supabase or a transactional provider.

## Phase 7 — Public demo

1. Add a dedicated demo tenant and isolated seed dataset.
2. Route `/demo` through the same controllers/views/services where practical.
3. Keep demo mutations read-only or disposable.
4. Prohibit company creation, invitations and access to private routes.

## Phase 8 — Quality assurance

Priority test groups:

- authentication and session security
- tenant isolation
- CSRF and authorization
- products, categories and uploads
- purchases and inventory movements
- sales, payments and receipts
- roles and invitations
- migrations and seeders
- demo isolation
- responsive UI and 404/500 handling

## Phase 9 — Documentation and deployment

1. Complete installation, migration and Supabase setup guides.
2. Document environment variables and secret handling.
3. Provide reproducible deployment instructions.
4. Remove personal assets and stale database credentials.
5. Record verified feature status and known limitations.

