FROM php:8.2-apache

# Instal·lar extensions necessàries per a PostgreSQL
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Copiar l'aplicació al directori de treball
COPY html/ /var/www/html/

# Assegurar els permisos correctes per a Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exposar el port 80
EXPOSE 80