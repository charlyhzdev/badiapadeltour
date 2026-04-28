FROM php:8.4-fpm

# Instalar dependencias del sistema incluyendo librerías para intl, zip y Node.js
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip libicu-dev \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs

# Instalar extensiones PHP necesarias para Filament y Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
