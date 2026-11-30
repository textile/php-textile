FROM php:8.6-cli

RUN apt-get update && apt-get install -y \
    bash \
    git \
    libonig-dev \
    libz-dev \
    zip \
    wget

RUN docker-php-ext-install mbstring

COPY --from=composer:2.11 /usr/bin/composer /usr/bin/composer

WORKDIR /app
