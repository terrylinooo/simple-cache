ARG PHP_VERSION=7.4
FROM php:${PHP_VERSION}-cli

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN install-php-extensions apcu memcache memcached mongodb pdo_mysql redis xdebug zip

# The legacy apc_* functions are only available through apcu_bc, which does not support PHP 8.
RUN if [ "$(php -r 'echo PHP_MAJOR_VERSION;')" = "7" ]; then install-php-extensions apcu_bc; fi

RUN { echo "apc.enable_cli=1"; echo "xdebug.mode=off"; } > "$PHP_INI_DIR/conf.d/zz-dev.ini"

WORKDIR /app
