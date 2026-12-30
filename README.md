# POS Sales System

PHP/AdminLTE point-of-sale application currently under incremental modernization.

## Current status

The repository is in **architecture audit / migration planning**. It is not yet a multi-tenant application and is not connected to Supabase.

Confirmed current stack:

- PHP procedural entry points with `mysqli`
- AdminLTE 3
- jQuery, DataTables and AJAX endpoints
- Direct SQL in model and helper code
- Session-based authentication
- Password hashing with a legacy SHA-256 fallback
- MySQL database named `dbsistema`

## Repository layout

- `ajax/`: HTTP endpoints that currently implement CRUD and authentication operations
- `models/`: database-oriented classes for the existing entities
- `views/`: PHP views and shared layout templates
- `config/`: database and session authorization helpers
- `public/`: static assets and third-party libraries
- `files/`: uploaded product and user images
- `router.php`: basic static-file front router

## Installation (current implementation)

This is the legacy application setup. A future setup will be documented after the MVC foundation and environment abstraction are implemented.

1. Start PHP and MySQL.
2. Create a database named `dbsistema`.
3. Import the existing MySQL dump.
4. Use the PHP built-in server with `router.php`.
5. Serve the application from the repository root.

Example:

```powershell
php -S localhost:8000 router.php
```

Do not use this setup with real credentials or production data.

## Configuration

The legacy database credentials are currently defined in `config/global.php`. Before the foundation phase is complete, copy secrets out of source control and use environment variables.

See `.env.example` for the variables that will be consumed by the target application.

## Security notice

The current application must not be deployed as a public or production POS system until at least:

- SQL is parameterized,
- CSRF protection is implemented,
- authentication is moved to server-side MVC routes,
- tenant isolation is implemented,
- upload validation is tightened,
- secure session configuration is enabled,
- the MySQL dump and migration plan are validated.

## Documentation

- [Architecture audit](docs/architecture-audit.md)
- [Implementation roadmap](docs/implementation-roadmap.md)

