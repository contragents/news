FROM php:8.2-fpm-alpine

# Устанавливаем Composer глобально
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Устанавливаем рабочую директорию
WORKDIR /var/www/html

# Установка зависимостей, включая Xdebug, Redis и Curl
RUN apk update && apk add --no-cache \
    mysql-client \
    git \
    autoconf \
    build-base \
    $PHPIZE_DEPS \
    linux-headers \
    curl-dev \
    \
    && pecl install xdebug redis \
    \
    && docker-php-ext-install pdo pdo_mysql mysqli curl \
    \
    && docker-php-ext-enable redis \
    \
    && apk del build-base $PHPIZE_DEPS linux-headers curl-dev \
    \
    && rm -rf /var/cache/apk/*

# Логика XDEBUG
ARG YII_ENV

COPY xdebug.ini /usr/local/etc/php/conf.d/99-xdebug.ini

# Включаем Xdebug только если YII_ENV == 'dev'
RUN if [ "$YII_ENV" = "dev" ]; then \
      docker-php-ext-enable xdebug; \
    else \
      rm /usr/local/etc/php/conf.d/99-xdebug.ini; \
    fi