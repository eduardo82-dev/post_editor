FROM php:8.4-fpm

RUN apt-get update && apt-get install -y unzip && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN mkdir -p /var/smarty/compile /var/smarty/cache \
    && chown -R www-data:www-data /var/smarty

WORKDIR /var/www
