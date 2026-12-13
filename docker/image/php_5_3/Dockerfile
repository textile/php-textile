FROM orsolin/docker-php-5.3-apache:latest@sha256:4806c81da05d1fa39997982dec67ef7f78402c455736ac6b19a3c00a4df171be

COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
