# Deployment Checklist

- [ ] Configure `DB_PASS`, `MYSQL_ROOT_PASSWORD`, and a unique `SESSION_SECRET` as secrets.
- [ ] Confirm the MySQL service is available and initialized with `rwggm/backend/db.sql`.
- [ ] Build and deploy the Node.js Docker image (Node 22 runtime).
- [ ] Configure HTTPS and reverse-proxy traffic to port `8080`.
- [ ] Verify the public website at `/`.
- [ ] Verify the admin panel at `/admin` and sign in with a valid database admin account.
- [ ] Test the contact and prayer-request forms.
- [ ] Test create, edit, and delete actions in admin sections.
- [ ] Confirm MySQL backups and log monitoring are configured.
- [ ] Rotate any seeded or previously shared credentials.

PHP-only hosting is not supported by the migrated application.
