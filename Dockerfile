FROM php:7.4.33-cli-alpine AS dependencies
WORKDIR /build
RUN apk add --no-cache unzip \
    && curl -fsSL https://getcomposer.org/download/1.10.14/composer.phar -o /usr/local/bin/composer \
    && echo 'ec8c97badf06c1d51bdc2fe16d75bc7306a08a112b12a34563ff8da5d6621db7  /usr/local/bin/composer' | sha256sum -c - \
    && chmod +x /usr/local/bin/composer \
    && composer --version
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-plugins --no-scripts --no-autoloader --prefer-dist --no-interaction

FROM php:7.4.33-apache-bullseye

RUN docker-php-ext-install pdo_mysql bcmath \
    && a2enmod rewrite \
    && sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY --from=dependencies /build/vendor ./vendor
COPY . .
RUN --mount=from=dependencies,source=/usr/local/bin/composer,target=/usr/local/bin/composer \
    composer check-platform-reqs \
    && mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache \
    && composer dump-autoload --no-dev --no-plugins --no-scripts --optimize

CMD ["sh", "-c", "su -s /bin/sh www-data -c 'php artisan package:discover && php artisan cache-hardsets' && exec apache2-foreground"]
