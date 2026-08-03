# ============================================================
# Stage 1 — Frontend: compile Vite assets
# ============================================================
FROM node:20-alpine AS frontend

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --prefer-offline
COPY . .
RUN npm run build

# ============================================================
# Stage 2 — App: PHP-FPM + Laravel
# ============================================================
FROM php:8.4-fpm-alpine AS app

# System dependencies
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    zip \
    unzip \
    oniguruma-dev \
    icu-dev \
    linux-headers

# PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies (layer-cached separately)
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-interaction \
        --optimize-autoloader

# Copy application source
COPY . .

# Overlay Vite-built assets
COPY --from=frontend /app/public/build ./public/build

# Finalise composer autoload with all files present
RUN composer dump-autoload --optimize --no-dev

# Permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# PHP config
COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini

# Entrypoint
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 9000
ENTRYPOINT ["/entrypoint.sh"]
CMD ["php-fpm"]

# ============================================================
# Stage 3 — Nginx: static files baked-in + reverse proxy
# ============================================================
FROM nginx:1.25-alpine AS nginx

# Copy compiled public directory from app stage
COPY --from=app /var/www/html/public /var/www/html/public

# Nginx site template; image entrypoint substitutes DOMAIN at startup.
COPY docker/nginx/default.conf.template /etc/nginx/templates/default.conf.template

EXPOSE 80
