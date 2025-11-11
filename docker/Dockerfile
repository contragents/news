FROM php:8.2-fpm-alpine

# Устанавливаем Composer глобально
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Устанавливаем рабочую директорию
WORKDIR /var/www/html

# Установка зависимостей, включая Xdebug
RUN apk update && apk add --no-cache \
    mysql-client \
    git \
    autoconf \
    && pecl install xdebug \
    && rm -rf /var/cache/apk/*

# Установка зависимостей MySQL
RUN apk add --no-cache $PHPIZE_DEPS \
    && docker-php-ext-install pdo pdo_mysql mysqli \
    && apk del $PHPIZE_DEPS

# Логика XDEBUG
ARG YII_ENV

# Предполагаем, что у вас есть файл xdebug.ini в контексте сборки
COPY xdebug.ini /usr/local/etc/php/conf.d/99-xdebug.ini

# ❗️ Включаем Xdebug только если YII_ENV == 'dev'
RUN if [ "$YII_ENV" = "dev" ]; then \
      docker-php-ext-enable xdebug; \
    else \
      rm /usr/local/etc/php/conf.d/99-xdebug.ini; \
    fi