# 📋 Infinityfree Deployment Checklist

## Pre-Deployment (5 minutes)

- [ ] Created Infinityfree account at https://www.infinityfree.net/
- [ ] Created website with domain `rwggm.epizy.com` (or chosen domain)
- [ ] Got FTP credentials from dashboard
- [ ] Downloaded FileZilla or have access to File Manager

## Database Setup (10 minutes)

- [ ] Accessed PHPMyAdmin from Infinityfree dashboard
- [ ] Created new database: `rwggm_db`
- [ ] Noted database username and password
- [ ] Imported `rwggm/backend/db.sql` into PHPMyAdmin

## File Upload (15 minutes)

- [ ] Connected via FTP using FileZilla
- [ ] Uploaded to `htdocs/` folder:
  - [ ] `index.php`
  - [ ] `.htaccess`
  - [ ] `rwggm/` folder (complete)
  - [ ] `config.production.php`

## Configuration (5 minutes)

- [ ] Edited `rwggm/backend/config.php` with your Infinityfree credentials:
  ```
  DB_HOST = localhost
  DB_NAME = rwggm_db
  DB_USER = [your_infinityfree_username]
  DB_PASS = [your_infinityfree_password]
  ```

- [ ] Updated `SITE_URL` to your domain: `https://rwggm.epizy.com`

## Testing (5 minutes)

- [ ] Visited `https://rwggm.epizy.com` → Frontend loads
- [ ] Visited `https://rwggm.epizy.com/backend/admin/` → Admin panel loads
- [ ] Logged in with `admin` / `admin123`
- [ ] Created test event → Appears on frontend
- [ ] Checked database in PHPMyAdmin

## Post-Deployment

- [ ] Enable HTTPS/SSL (usually automatic on Infinityfree)
- [ ] Change default admin password
- [ ] Add your real logo/branding
- [ ] Test all API endpoints
- [ ] Set up email notifications (if needed)
- [ ] Document admin credentials securely

## Troubleshooting Commands

If you encounter issues, check:

```bash
# Check file permissions
chmod 755 rwggm/uploads

# Test database connection via simple script
# Create test.php with PDO connection code
```

## Support Resources

- Infinityfree Help: https://www.infinityfree.net/support/
- This guide: INFINITYFREE_DEPLOYMENT.md
- PHP version: 7.4+ recommended
- MySQL version: 5.7+ required

---

**Once you've completed all steps above, your site is LIVE! 🎉**

Share your site URL: `https://rwggm.epizy.com` with your church community!
