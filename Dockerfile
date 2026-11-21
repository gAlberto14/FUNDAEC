# Imagen de produccion para Render, Railway, Koyeb, Fly.io o cualquier host con Docker.
FROM php:8.3-apache

# Extensiones necesarias: MySQL/MariaDB, GD (TCPDF) y zip.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd zip opcache \
    && rm -rf /var/lib/apt/lists/*

# Apache: DocumentRoot en public/, .htaccess activo.
RUN a2enmod rewrite headers \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' \
        /etc/apache2/sites-available/*.conf \
        /etc/apache2/apache2.conf \
        /etc/apache2/conf-available/*.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!' /etc/apache2/apache2.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .

RUN mkdir -p public/uploads public/downloads \
    && chown -R www-data:www-data public/uploads public/downloads

ENV PORT=8080
EXPOSE 8080

# Render inyecta la variable PORT; Apache escucha en ese puerto.
CMD ["sh", "-c", "sed -i \"s/^Listen 80$/Listen ${PORT:-8080}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-8080}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
