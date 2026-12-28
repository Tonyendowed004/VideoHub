FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends ca-certificates unzip && docker-php-ext-install pdo pdo_mysql && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader && chown -R www-data:www-data /var/www/html
COPY .docker/ports.conf /etc/apache2/ports.conf
COPY .docker/videohub.conf /etc/apache2/sites-available/000-default.conf
EXPOSE 10000
CMD ["apache2-foreground"]
