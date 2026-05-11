# Dockerfile for Revealed Word Ministry
FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Enable Apache modules
RUN a2enmod rewrite headers

# Set working directory
WORKDIR /var/www/html

# Copy application files into the web root expected by the frontend routes
COPY rwggm/frontend/ /var/www/html/
COPY rwggm/backend/ /var/www/html/backend/
COPY rwggm/uploads/ /var/www/html/uploads/
COPY .htaccess /var/www/html/.htaccess

# Copy production config
COPY config.production.php /var/www/html/backend/config.php

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/uploads \
    && chmod -R 755 /var/www/html/backend/uploads

# Copy custom Apache config
COPY apache-config.conf /etc/apache2/sites-available/000-default.conf

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
