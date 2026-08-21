FROM php:8.5-cli

# 1. Instalar herramientas del sistema operativo
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git

# 2. Instalar extensiones de PHP por separado (Evita conflictos en PHP 8.5)
RUN docker-php-ext-install pdo pdo_pgsql

# 3. Traer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]
