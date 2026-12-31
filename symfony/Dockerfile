# https://hub.docker.com/_/php
FROM php:8.5-apache@sha256:482f5e761acf3dae9115046094165205ec33f6492de9d0f1fc714a634f2b2d5e AS base
WORKDIR /app
# lets a worker finish its message before it stops
RUN docker-php-ext-install pcntl

FROM base AS tools
ENV COMPOSER_VERSION=2.11.4 \
    COMPOSER_SHA256=564e8ef1c09f08d3e3244b652e61379ee5153a8ea014debce0490ac9f81ec8de \
    COMPOSER_ALLOW_SUPERUSER=1
RUN apt-get update \
    && apt-get install --yes --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && curl -fsSL "https://getcomposer.org/download/${COMPOSER_VERSION}/composer.phar" -o /usr/local/bin/composer \
    && echo "${COMPOSER_SHA256}  /usr/local/bin/composer" | sha256sum --check \
    && chmod 755 /usr/local/bin/composer

FROM tools AS build
# names the folder of the sessions and of the attempts to sign in, during the build, because Symfony writes it in its cache
ENV APP_ENV=prod APP_SHARE_DIR=/data/share
# comes before the code, so that a change of the code does not download the libraries again
COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction
COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && composer dump-env prod \
    && php bin/console cache:warmup

FROM base
ENV APP_ENV=prod APP_SHARE_DIR=/data/share
RUN mv "${PHP_INI_DIR}/php.ini-production" "${PHP_INI_DIR}/php.ini" \
    && : > /etc/apache2/ports.conf \
    && install -d -o www-data -g www-data /data
COPY docker/php.ini /usr/local/etc/php/conf.d/arcade.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --from=build --chown=www-data:www-data /app /app
USER www-data
EXPOSE 8080
HEALTHCHECK --interval=10s --start-period=5s CMD curl --fail --silent --output /dev/null http://127.0.0.1:8080/scores
