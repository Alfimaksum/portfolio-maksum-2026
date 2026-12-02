# syntax=docker/dockerfile:1

FROM php:8.3-cli-bookworm AS php-base

WORKDIR /var/www/html

# Install sistem dependensi & ekstensi PHP yang dibutuhkan Laravel 13, PostgreSQL, dan Filament v3
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    pdo_sqlite \
    intl \
    zip \
    gd \
    bcmath \
    mbstring \
    xml \
    opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Stage 1: Install dependensi PHP produksi
FROM php-base AS vendor

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Stage 2: Build aset frontend (Vite + Tailwind CSS v4 + React)
FROM node:22-bookworm-slim AS frontend

WORKDIR /var/www/html

COPY package.json package-lock.json vite.config.js tsconfig.json ./
RUN npm ci --omit=dev

COPY resources ./resources
COPY --from=vendor /var/www/html/vendor ./vendor
RUN npm run build

# Stage 3: Runtime produksi final
FROM php-base AS app

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

COPY . .
COPY --from=vendor /var/www/html/vendor ./vendor
COPY --from=frontend /var/www/html/public/build ./public/build

# Regenerasi autoloader, package discovery, dan aset Filament
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi \
    && php artisan filament:upgrade \
    && chmod +x start.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD ["sh", "start.sh"]

