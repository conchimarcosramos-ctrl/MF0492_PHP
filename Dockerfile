FROM php:8.3.6-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo_pgsql pgsql

RUN a2enmod rewrite

COPY index.php /var/www/html

EXPOSE 80
