FROM php:8.3-fpm-alpine

# Install PHP extensions required for MySQL
RUN docker-php-ext-install pdo pdo_mysql mysqli

WORKDIR /var/www/html
