FROM php:8.4-fpm-alpine

# Расширение pdo_pgsql позволяет PHP работать с PostgreSQL через PDO
RUN apk add --no-cache postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql

WORKDIR /var/www/html
