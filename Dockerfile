# Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app
COPY package.json ./
RUN npm install
COPY . .
RUN npm run build

# Laravel application
FROM php:8.3-cli

RUN apt-get update && apt-get install -y unzip libsqlite3-dev libonig-dev \
    && docker-php-ext-install pdo_sqlite mbstring bcmath \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# Create Laravel directories BEFORE Composer install
RUN mkdir -p bootstrap/cache \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    && chmod -R 775 bootstrap/cache storage

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader