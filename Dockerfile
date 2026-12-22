# Imagen base oficial de PHP 8.4 en línea de comandos
FROM php:8.4-cli

# Instalamos librerías del sistema y extensiones que necesita Laravel con PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql pgsql intl \
    && rm -rf /var/lib/apt/lists/*

# Copiamos Composer desde su imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Carpeta de trabajo dentro del contenedor
WORKDIR /var/www/html

# Copiamos los archivos del proyecto
COPY . .

# Exponemos el puerto donde corre artisan serve
EXPOSE 8000

# Levantamos el servidor de Laravel escuchando en todas las interfaces
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]