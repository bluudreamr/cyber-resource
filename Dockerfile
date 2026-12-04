# Cyber Resource: PHP 8.3 + Apache container used by Render (and optional local testing).
FROM php:8.3-apache

# MySQL drivers for the back end (PDO is what includes/config.php uses).
RUN docker-php-ext-install pdo_mysql mysqli opcache

# OPcache keeps compiled PHP in memory so pages are not re-parsed on every
# request. The container is rebuilt on every deploy, so it never needs to
# check files for changes.
RUN { echo 'opcache.enable=1'; echo 'opcache.validate_timestamps=0'; \
      echo 'opcache.memory_consumption=64'; echo 'opcache.max_accelerated_files=4000'; } \
    > "$PHP_INI_DIR/conf.d/opcache-recommended.ini"

# Render tells the app which port to listen on through $PORT (10000 by default).
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf \
 && a2enmod rewrite headers \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000
