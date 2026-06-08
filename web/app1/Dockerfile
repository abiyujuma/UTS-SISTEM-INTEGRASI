FROM php:8.2-cli

RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www

COPY web/app1/ .

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN composer install --no-interaction

EXPOSE 8000

CMD ["php","artisan","serve","--host=0.0.0.0","--port=8000"]