FROM php:8.3-cli

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress --no-scripts

COPY . .

RUN composer dump-autoload --optimize \
    && php bin/console cache:clear --env=prod --no-debug

EXPOSE 8010

CMD ["sh", "-lc", "php bin/console doctrine:migrations:migrate --no-interaction && php -S 0.0.0.0:8010 -t public"]
