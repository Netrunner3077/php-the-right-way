FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /lesson

# Файл блокировки фиксирует версии зависимостей.
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-dev --prefer-dist

# Копируем только используемые исходники. .env в образ не попадает.
COPY app/ ./app/
COPY public/ ./public/
COPY views/ ./views/
COPY transaction_files/ ./transaction_files/
COPY index.php ./
