# Stage 1: Install production Composer dependencies
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Stage 2: FrankenPHP production container (PHP 8.4+ required by Laravel 13)
FROM dunglas/frankenphp:php8.4-alpine

WORKDIR /app

# Install system CA certificates & required PHP extensions for Laravel, PostgreSQL, and QR generation
RUN apk add --no-cache ca-certificates && install-php-extensions \
    pdo_pgsql \
    pdo_sqlite \
    bcmath \
    gd \
    opcache \
    zip

# Copy application source and production vendor dependencies
COPY . /app
COPY --from=vendor /app/vendor /app/vendor

# Copy FrankenPHP Caddyfile to FrankenPHP's expected config path
COPY Caddyfile /etc/frankenphp/Caddyfile

# Ensure Caddy/FrankenPHP state and Laravel caches use writable directories
ENV XDG_CONFIG_HOME=/tmp/caddy-config \
    XDG_DATA_HOME=/tmp/caddy-data

# Tune PHP OPcache for production container performance
RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=10000'; \
        echo 'opcache.validate_timestamps=0'; \
    } > /usr/local/etc/php/conf.d/opcache-prod.ini

RUN mkdir -p /app/storage/framework/cache/data \
             /app/storage/framework/sessions \
             /app/storage/framework/views \
             /app/storage/logs \
             /app/bootstrap/cache \
    && php artisan view:cache \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
