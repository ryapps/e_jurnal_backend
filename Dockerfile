FROM php:8.2-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev libicu-dev curl \
    && docker-php-ext-install pdo pdo_mysql zip gd bcmath mbstring xml intl

# Set working dir
WORKDIR /var/www/html

# Copy composer & install
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy project
COPY . .

# Pastikan folder ada sebelum install
RUN mkdir -p bootstrap/cache storage/framework/{sessions,cache,views} storage/logs \
    && chmod -R 775 bootstrap/cache storage \
    && chown -R www-data:www-data bootstrap/cache storage

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9005

# Default jalankan php-fpm (production mode)
CMD ["php-fpm"]
