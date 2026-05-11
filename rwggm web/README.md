# Revealed Word of God Global Ministry

A modern web application for church ministry management with live streaming capabilities.

## Features

- 📅 **Event Management**: Create and manage church events with live streaming support
- 🎥 **Live Streaming**: Add YouTube/Facebook live stream URLs to events
- 👥 **Admin Panel**: Complete admin interface for content management
- 📱 **Responsive Design**: Mobile-friendly frontend
- 🐳 **Docker Ready**: Easy deployment with Docker

## Quick Start

### Using Docker (Recommended)

1. **Clone or download the project**
2. **Build and run with Docker Compose:**
   ```bash
   docker-compose up -d
   ```
3. **Access the application:**
   - Frontend: http://localhost
   - Admin Panel: http://localhost/backend/admin/

### Manual Deployment

1. **Requirements:**
   - PHP 7.4+ with PDO MySQL extension
   - MySQL 5.7+ or MariaDB 10.0+
   - Apache/Nginx web server

2. **Setup:**
   - Upload all files to your web server
   - Import `backend/db.sql` into your MySQL database
   - Update `backend/config.php` with your database credentials
   - Set proper permissions on `uploads/` directories

3. **Access:**
   - Frontend: `https://yourdomain.com`
   - Admin: `https://yourdomain.com/backend/admin/`
   - Default login: `admin` / `admin123`

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `DB_HOST` | Database host | `localhost` |
| `DB_NAME` | Database name | `revealed_word_ministry` |
| `DB_USER` | Database username | `root` |
| `DB_PASS` | Database password | `` |
| `SITE_URL` | Site URL | `http://localhost` |
| `ENVIRONMENT` | Environment | `development` |

## Deployment Options

- **Heroku**: Use the Dockerfile for container deployment
- **Docker**: Use `docker-compose.yml` for local/container deployment
- **Traditional Hosting**: Upload files and configure manually
- **VPS/Cloud**: Use Docker or manual setup

## Support

For issues or questions, check the `DEPLOYMENT_GUIDE.md` file for detailed instructions.