FROM php:7.3.6-fpm-alpine
ARG SSH_PRIVATE_KEY

WORKDIR /app

RUN apk --update upgrade \
    && apk add --no-cache autoconf automake make gcc g++ icu-dev rabbitmq-c rabbitmq-c-dev postgresql-libs postgresql-dev openssh-client \
    && pecl install amqp-1.9.4 \
    && pecl install apcu-5.1.17 \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        opcache \
        intl \
        pgsql \
        pdo_pgsql \
    && docker-php-ext-enable \
        amqp \
        apcu \
        opcache

COPY docker/prod/php /usr/local/etc/php/
COPY . ./

RUN mkdir -p /app/var/cache
RUN mkdir -p /app/var/logs

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1
RUN composer global require "hirak/prestissimo" --prefer-dist --no-progress --no-suggest --classmap-authoritative \
	&& rm -rf /root/.composer/cache/*

RUN composer install --optimize-autoloader --no-progress && composer clear-cache
RUN bin/console c:c --env=prod

RUN adduser -D appto

RUN chown -R www-data:appto /app/var/

#USER appto
CMD ["./vendor/bin/heroku-php-nginx -C ./etc/infrastructure/prod/nginx/heroku.conf ./public/"]
