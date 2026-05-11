FROM php:8.1-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpng-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
        zip \
    && docker-php-ext-install pdo_mysql mbstring exif bcmath gd zip \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY frontend/ /var/www/html/
COPY backend/ /var/www/html/backend/
COPY uploads/ /var/www/html/uploads/
COPY index.php /var/www/html/index.php
COPY .htaccess /var/www/html/.htaccess
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY backend/config.docker.php /var/www/html/backend/config.php

RUN mkdir -p /var/www/html/uploads /var/www/html/backend/uploads \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/uploads /var/www/html/backend/uploads

EXPOSE 80

CMD ["apache2-foreground"]
