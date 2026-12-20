# Deployment Status

The app is configured for deployment as a Node.js 22 TypeScript application with MySQL.

- Public site: `/`
- Admin panel: `/admin`
- Database schema: `rwggm/backend/db.sql`
- Container port: `8080`

Before deployment, supply `DB_PASS`, `MYSQL_ROOT_PASSWORD`, and a unique `SESSION_SECRET` through the hosting platform's secret configuration. Import the database schema when creating a new database. Back up existing MySQL data before upgrades.

PHP/Apache and PHP-only shared hosting are no longer supported. See `DEPLOYMENT_GUIDE.md` for the deployment checklist.
