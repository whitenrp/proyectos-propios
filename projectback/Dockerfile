FROM php:8.2-fpm-alpine

# Instala dependencias del sistema necesarias
RUN apk add --no-cache \
    libpq \
    postgresql-client

# Compila extensiones PHP necesarias
RUN apk add --no-cache --virtual .build-deps \
    postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && apk del .build-deps

WORKDIR /var/www/html

# Copia la aplicación completa
COPY . .

# Establece permisos para directorios
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html/storage 2>/dev/null || true && \
    chmod -R 755 /var/www/html/bootstrap/cache 2>/dev/null || true

EXPOSE 9000

CMD ["php-fpm"]
