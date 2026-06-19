# Stage 1: Build PHP dependencies
FROM php:8.2-fpm-alpine as vendor

WORKDIR /var/www

RUN docker-php-ext-install pdo pdo_mysql bcmath

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --no-dev \
    --prefer-dist

# Stage 2: Build frontend assets
FROM node:20-alpine as frontend

WORKDIR /var/www

COPY package.json package-lock.json* vite.config.js ./
COPY resources ./resources

RUN npm install && npm run build

# Stage 3: Application build
FROM php:8.2-fpm-alpine

WORKDIR /var/www

RUN docker-php-ext-install pdo pdo_mysql bcmath

# Copy vendor
COPY --from=vendor /var/www/vendor ./vendor

# Copy built assets
COPY --from=frontend /var/www/public/build ./public/build

# Copy rest of application code
COPY . .

# Permissions
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
