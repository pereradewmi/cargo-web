FROM php:8.2-fpm


# RUN apt-get update && apt-get install -y \
#     git unzip curl libzip-dev zip libpng-dev nginx \
#     && docker-php-ext-install zip pdo pdo_mysql \
#     && pecl install redis && docker-php-ext-enable redis

RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev zip libpng-dev libjpeg-dev libfreetype6-dev nginx \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install zip pdo pdo_mysql gd \
    && pecl install redis && docker-php-ext-enable redis

WORKDIR /var/www

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY . /var/www
# RUN composer install --ignore-platform-req=ext-gd
RUN composer update

RUN php artisan optimize:clear
RUN php artisan storage:link

RUN chown -R www-data:www-data /var/www/storage && chmod -R 775 /var/www/storage \
    && chown -R www-data:www-data /var/www/bootstrap/cache && chmod -R 775 /var/www/bootstrap/cache

COPY nginx.conf /etc/nginx/sites-available/default
RUN rm -f /etc/nginx/sites-enabled/default && ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/


EXPOSE 80


CMD ["sh", "-c", "nginx -g 'daemon off;' & php-fpm"]