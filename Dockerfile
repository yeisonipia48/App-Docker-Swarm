FROM php:8.3-apache

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
        curl \
        nano \
        iputils-ping \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable pdo_mysql

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-safe-residence.ini
COPY docker/apache-security.conf /etc/apache2/conf-available/apache-security.conf
RUN a2enconf apache-security

COPY ./safe/. /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS http://127.0.0.1/ >/dev/null || exit 1
