# Revealed Word of God Global Ministry

The public website and API run on Node.js with a TypeScript backend. MySQL remains the application database.

## Run with Docker Compose

Set `DB_PASS`, `MYSQL_ROOT_PASSWORD`, and `SESSION_SECRET` in the deployment environment, then build and start the services with Docker Compose. The site is served at `http://localhost:8080`.

The MySQL container initializes a new database from `rwggm/backend/db.sql` on first startup. Existing database volumes are preserved and are not automatically migrated.

## Run the Node server directly

Requirements: Node.js 22+ and an existing MySQL database initialized from `rwggm/backend/db.sql`.

Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `SESSION_SECRET`, and optionally `PORT`; then install dependencies, build with `npm run build`, and start with `npm start`. Development mode is available with `npm run dev`.

## API

Public endpoints include `/api/events`, `/api/gallery`, `/api/schedules`, `/api/branches`, `/api/contact`, and `/api/prayer-requests`. Admin authentication is at `/api/admin/login` and `/api/admin/logout`. Authenticated CRUD endpoints are under `/api/admin/{events,gallery,schedules,branches,messages,prayer_requests,subscribers}`.

Admin routes use an HTTP-only session cookie. Set a unique, private `SESSION_SECRET` for deployment.

## Migration note

The former PHP admin pages and hosting instructions are not used by the Node runtime. Existing MySQL data remains in place, but the PHP admin interface has not yet been replaced by a browser-based TypeScript admin UI. Use the protected `/api/admin/*` endpoints as the migrated admin API.

Traditional PHP-only hosting is no longer supported; deploy to Node.js hosting or Docker/VPS.
