# Deployment Guide

The application uses a TypeScript Node.js server and MySQL. Deploy it on a Node-capable host or with Docker Compose; PHP-only shared hosting is not supported.

## Docker Compose deployment

1. Configure `DB_PASS`, `MYSQL_ROOT_PASSWORD`, and `SESSION_SECRET` as deployment secrets.
2. Build and start the services using your Docker Compose interface or deployment provider.
3. Expose port `8080` through your reverse proxy and enable HTTPS.
4. Open `/` for the ministry website and `/admin` for the admin panel.

The database schema is initialized from `rwggm/backend/db.sql` only when MySQL creates a fresh data directory. Existing volumes are not overwritten.

## Node deployment

Use Node.js 22 or later. Configure `PORT`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, and a strong `SESSION_SECRET`. Build the project with `npm run build` and start the compiled server with `npm start`. The MySQL schema must already be imported from `rwggm/backend/db.sql`.

## Admin

The browser-based admin panel is available at `/admin`. It supports login and management of events, gallery entries, schedules, branches, messages, prayer requests, and subscribers. Admin credentials are stored in the MySQL `admin_users` table; change any seeded credentials before production use.

## Production checklist

- Use HTTPS and a unique session secret.
- Keep the database private and restrict database user permissions.
- Back up the MySQL volume.
- Verify the admin login and each required public form after deployment.
- Do not deploy default or shared credentials.

Traditional PHP/Apache deployment instructions have been retired.
