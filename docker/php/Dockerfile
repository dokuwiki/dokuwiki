# Development image for DokuWiki, see DEVELOPMENT.md
ARG PHP_VERSION=8.4
FROM php:${PHP_VERSION}-cli

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# extensions: one per line, shared with GitHub Actions
COPY extensions /tmp/extensions
RUN apt-get update \
    && apt-get install --yes --no-install-recommends git unzip msmtp curl \
    && rm --recursive --force /var/lib/apt/lists/* \
    && install-php-extensions $(cat /tmp/extensions)

# Debug and coverage extensions are optional: on a brand-new PHP release they
# may not compile yet (pcov and Xdebug on 8.6 in December 2026), so skip them then.
RUN for ext in xdebug pcov; do \
        install-php-extensions "$ext" || echo "WARNING: $ext is not available for this PHP version, skipped"; \
    done

COPY php.ini /usr/local/etc/php/conf.d/zz-dokuwiki-dev.ini
COPY router.php prepend.php /usr/local/lib/dokuwiki/
RUN echo "auto_prepend_file = /usr/local/lib/dokuwiki/prepend.php" > /usr/local/etc/php/conf.d/zz-dokuwiki-prepend.ini
COPY entrypoint.sh /usr/local/bin/dokuwiki-entrypoint

# Composer home and cache shared by root and the host user the server runs as.
ENV COMPOSER_HOME=/composer \
    COMPOSER_CACHE_DIR=/composer/cache \
    HOME=/tmp \
    PHP_CLI_SERVER_WORKERS=4 \
    XDEBUG_MODE=off
RUN mkdir --parents /composer/cache && chmod --recursive 1777 /composer \
    && chmod 755 /usr/local/bin/dokuwiki-entrypoint

WORKDIR /var/www/dokuwiki
EXPOSE 8080
ENTRYPOINT ["dokuwiki-entrypoint"]
CMD ["php", "-S", "0.0.0.0:8080", "-t", "/var/www/dokuwiki", "/usr/local/lib/dokuwiki/router.php"]
