# Dockerfile

# Usa la imagen base de PHP 8.2 con Apache
FROM php:8.2.29-apache

# Instala el driver mysqli y pdo_mysql
# El comando docker-php-ext-install se encarga de habilitarlo
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable pdo_mysql
