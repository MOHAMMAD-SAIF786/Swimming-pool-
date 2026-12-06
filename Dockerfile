FROM dunglas/frankenphp:1-php8.4-bookworm AS php-base

RUN install-php-extensions \
    exif \
    gd \
    intl \
    opcache \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    zip

RUN printf 'upload_max_filesize=4M\npost_max_size=5M\n' > /usr/local/etc/php/conf.d/uploads.ini

FROM node:22-bookworm-slim AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

FROM php-base AS app-build

WORKDIR /app

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p bootstrap/cache storage/framework/views \
    && rm -f bootstrap/cache/*.php \
    && composer dump-autoload --no-dev --no-interaction --optimize \
    && php artisan route:cache \
    && php artisan view:cache \
    && rm -f database/database.sqlite

FROM php-base AS runtime

WORKDIR /app

COPY --from=app-build /app /app
COPY Caddyfile /etc/caddy/Caddyfile
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

ENV APP_ENV=production \
    APP_DEBUG=false \
APP_MAINTENANCE_DRIVER=file \
APP_MAINTENANCE_STORE=database \
    DB_CONNECTION=pgsql \
    FILESYSTEM_DISK=s3 \
    PUBLIC_DISK_DRIVER=s3 \
    CACHE_STORE=database \
    SESSION_DRIVER=cookie \
    QUEUE_CONNECTION=database \
    FILEBASE_REGION=auto \
    FILEBASE_ENDPOINT=https://s3.filebase.io \
    LARAVEL_STORAGE_PATH=/tmp/laravel-storage \
    VIEW_COMPILED_PATH=/app/storage/framework/views \
    LOG_CHANNEL=stderr

EXPOSE 80

ENTRYPOINT ["docker-entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
