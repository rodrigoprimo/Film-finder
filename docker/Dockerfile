FROM php:8.2.17-apache-bullseye
COPY Film-finder /var/www/
COPY vhosts.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/

RUN apt-get update && apt-get install -y && \
    docker-php-ext-install pdo_mysql

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer




