# Stage 1: Build Assets (Node)
FROM node:10-alpine AS assets-builder
WORKDIR /app
COPY package*.json webpack.mix.js ./
COPY yarn.lock* ./
COPY resources ./resources
COPY public ./public

# Install build dependencies for node-sass (Python 2 is required for node-sass v4)
RUN apk add --no-cache python2 make g++

# Install dependencies and build assets
RUN yarn install && yarn run prod

# Stage 2: PHP Application
FROM php:8.3-fpm-alpine

# Set working directory
WORKDIR /var/www/html

# Install system dependencies & PHP extensions
RUN apk add --no-cache \
    curl \
    git \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    libxml2-dev \
    oniguruma-dev \
    icu-dev \
    mysql-client \
    shadow \
    nano

# Configure & Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        zip \
        bcmath \
        mbstring \
        xml \
        opcache \
        intl

# Configure OPcache for Production
RUN { \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.interned_strings_buffer=8'; \
        echo 'opcache.max_accelerated_files=10000'; \
        echo 'opcache.revalidate_freq=2'; \
        echo 'opcache.fast_shutdown=1'; \
        echo 'opcache.enable_cli=1'; \
    } > /usr/local/etc/php/conf.d/opcache-recommended.ini

# Install Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Copy application code
COPY . .

# Copy compiled assets from Stage 1 (overwriting empty ones if necessary)
COPY --from=assets-builder /app/public/js ./public/js
COPY --from=assets-builder /app/public/css ./public/css
COPY --from=assets-builder /app/mix-manifest.json ./public/mix-manifest.json

# Install dependencies (no dev dependencies, optimize autoloader)
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Set permissions for Laravel storage and cache directories
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
