ARG PHP_VERSION="8.4"
ARG COMPOSER_VERSION="latest"
ARG NODE_VERSION="24"

FROM composer:${COMPOSER_VERSION} AS composer_build

WORKDIR /app

ADD --chown=www-data:www-data . .

RUN composer install --no-dev --optimize-autoloader && \
    composer run post-autoload-dump && \
    composer run post-update-cmd && \
    composer run post-root-package-install && \
    composer run post-create-project-cmd

FROM node:${NODE_VERSION}-alpine3.21 AS node_build

WORKDIR /opt

COPY --from=composer_build /app .

RUN npm install && \
    npm run build

FROM php:${PHP_VERSION}-fpm-alpine

LABEL MAINTAINER="DITEC/SUPRO/GEMIB/NUMID"

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

COPY --chown=www-data:www-data --from=node_build /opt .

RUN install-php-extensions pdo_mysql && \
    install-php-extensions oci8-stable
