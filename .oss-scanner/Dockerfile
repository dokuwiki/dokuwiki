# Environment for the security scan of DokuWiki. The build context is the repository root.
#
# Apache serves the checkout in /src at http://127.0.0.1/ after "apache2ctl start".
FROM composer:2 AS composer
FROM php:8.4-apache-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git imagemagick unzip \
        libbz2-dev libfreetype-dev libicu-dev libjpeg-dev libldap-dev libpng-dev libwebp-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-configure ldap --with-libdir="lib/$(dpkg-architecture -qDEB_BUILD_MULTIARCH)" \
    && docker-php-ext-install -j"$(nproc)" bz2 gd intl ldap \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY . /src
WORKDIR /src

# Outgoing mail is appended to a log file, because there is no mail server
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && cp .oss-scanner/conf/php.ini "$PHP_INI_DIR/conf.d/dokuwiki.ini" \
    && touch /var/log/dokuwiki-mail.log \
    && chown www-data:www-data /var/log/dokuwiki-mail.log

RUN cp .oss-scanner/conf/apache.conf /etc/apache2/sites-available/000-default.conf \
    && cp .htaccess.dist .htaccess \
    && apache2ctl configtest

RUN composer install --working-dir=_test --no-interaction --no-progress --prefer-dist

# A wiki with ACLs, one user per role and a restricted namespace
RUN cp .oss-scanner/conf/local.php .oss-scanner/conf/acl.auth.php .oss-scanner/conf/users.auth.php conf/ \
    && mkdir -p data/pages/private \
    && echo 'Only members of the staff group can read this page.' > data/pages/private/start.txt \
    && git config --system --add safe.directory /src \
    && chown -R www-data:www-data /src

# Failing tests are reported in the build log, but do not stop the build
RUN runuser -u www-data -- sh -c 'cd _test && vendor/bin/phpunit --exclude-group internet,flaky' \
    || echo 'WARNING: some tests failed'
