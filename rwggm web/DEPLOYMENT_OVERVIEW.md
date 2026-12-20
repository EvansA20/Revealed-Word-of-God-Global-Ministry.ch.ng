# Deployment Overview

RWGGM is now a Node.js and TypeScript application backed by MySQL.

## Application URLs

- Public site: `/`
- Admin panel: `/admin`
- API: `/api/*`

## Runtime and services

The Node server listens on port `8080`. Docker Compose runs the app beside MySQL and initializes a new database from `rwggm/backend/db.sql`. Existing MySQL volumes are retained across deployments.

## Hosting

Use Docker/VPS or a managed service that supports Node.js 22 and MySQL connectivity. Shared PHP-only hosting and Apache/PHP deployment are no longer supported. Configure HTTPS at the hosting provider or reverse proxy.

## Required configuration

`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, and `SESSION_SECRET`. In Docker Compose, also configure `MYSQL_ROOT_PASSWORD`.

For build and production details, see `README.md` and `DEPLOYMENT_GUIDE.md`.
