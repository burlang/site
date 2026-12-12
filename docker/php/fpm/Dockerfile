FROM php:8.5-fpm-alpine

RUN apk add --no-cache mysql-client icu-dev libzip-dev \
  && docker-php-ext-install pdo_mysql intl zip

RUN mv $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini

COPY ./docker/php/common/conf.d /usr/local/etc/php/conf.d

WORKDIR /app
