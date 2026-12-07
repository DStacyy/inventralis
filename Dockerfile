# Tahap 1: bangun aset frontend (Vite, Tailwind, DaisyUI)
FROM node:22-alpine AS aset
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# Tahap 2: dasar PHP dengan extension yang dibutuhkan
FROM dunglas/frankenphp:1-php8.3-bookworm AS dasar
RUN install-php-extensions pdo_pgsql gd intl zip \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /app

# Tahap 3: pasang dependensi PHP
FROM dasar AS dependensi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --prefer-dist --optimize-autoloader

# Tahap 4: image akhir yang dijalankan
FROM dasar AS final
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
COPY --from=dependensi /app/vendor ./vendor
COPY --from=aset /build/public/build ./public/build
COPY Caddyfile /etc/frankenphp/Caddyfile

RUN composer dump-autoload --no-dev --classmap-authoritative \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && php artisan event:cache \
    && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]