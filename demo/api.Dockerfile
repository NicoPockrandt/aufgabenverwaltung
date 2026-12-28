FROM php:8-apache
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && a2disconf other-vhosts-access-log \
    && sed -i -e '/CustomLog/d' -e 's#/var/www/html#/var/www/backend/public#' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/backend/public>\n Require all granted\n FallbackResource /index.php\n</Directory>\n' > /etc/apache2/conf-enabled/api.conf
COPY backend/public /var/www/backend/public
COPY backend/src /var/www/backend/src
COPY demo/config.php /var/www/backend/config.php
COPY demo/pdf /var/www/backend/uploads
