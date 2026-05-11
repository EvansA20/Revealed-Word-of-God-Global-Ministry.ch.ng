# Revealed Word of God Global Ministry - Deployment Guide

## Project Overview
This is a PHP/MySQL web application for a church ministry with admin panel and public frontend.

## Files Structure
```
/ (root directory)
├── index.html (Frontend)
├── backend/
│   ├── config.php (Database configuration)
│   ├── db.sql (Database schema)
│   ├── admin/ (Admin panel)
│   ├── *.php (API endpoints)
│   └── uploads/ (File uploads)
├── uploads/ (Public uploads)
└── *.jpg (Images)
```

## Deployment Options

### Option 1: Traditional Web Hosting (Recommended)

#### Requirements:
- PHP 7.4+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB 10.0+
- Apache/Nginx web server
- FTP/SFTP access

#### Steps:

1. **Upload Files**
   - Upload all files to your web root directory
   - Ensure `backend/uploads/` and `uploads/` directories are writable (chmod 755)

2. **Database Setup**
   - Create a new MySQL database
   - Import `backend/db.sql`
   - Update `backend/config.php` with your database credentials

3. **Configuration**
   - Edit `backend/config.php`:
     ```php
     private $host = "localhost"; // or your DB host
     private $db_name = "your_database_name";
     private $username = "your_db_username";
     private $password = "your_db_password";
     ```

4. **Admin Setup**
   - Access `/backend/admin/login.php`
   - Default admin credentials: admin/admin123 (change after first login)

### Option 2: VPS/Cloud Server

#### Using Docker (Recommended for VPS)

1. **Create Dockerfile**
```dockerfile
FROM php:8.1-apache
RUN docker-php-ext-install pdo pdo_mysql
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/
EXPOSE 80
```

2. **Create docker-compose.yml**
```yaml
version: '3.8'
services:
  web:
    build: .
    ports:
      - "80:80"
    depends_on:
      - db
  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: your_password
      MYSQL_DATABASE: revealed_word_ministry
    volumes:
      - ./backend/db.sql:/docker-entrypoint-initdb.d/init.sql
```

3. **Deploy**
```bash
docker-compose up -d
```

### Option 3: Heroku Deployment

1. **Create Heroku app**
```bash
heroku create your-app-name
```

2. **Add PHP buildpack**
```bash
heroku buildpacks:set heroku/php
heroku buildpacks:add heroku/mysql
```

3. **Configure database**
```bash
heroku addons:create jawsdb:mysql
```

4. **Deploy**
```bash
git init
git add .
git commit -m "Initial commit"
git push heroku main
```

## Security Checklist

- [ ] Change default admin password
- [ ] Update SITE_URL in config.php
- [ ] Set proper file permissions
- [ ] Enable HTTPS/SSL
- [ ] Configure backup system
- [ ] Set up monitoring

## Post-Deployment

1. Test admin login
2. Test event creation
3. Test frontend event display
4. Verify file uploads work
5. Check all API endpoints

## Support

For issues, check:
- PHP error logs
- Database connection
- File permissions
- Web server configuration