FROM php:7.2-apache-stretch

ARG SSH_PRIVATE_KEY

WORKDIR /app

RUN apt-get update
RUN apt-get install -y git zip unzip zlib1g-dev libpng-dev libxml2-dev openssh-client
RUN docker-php-ext-install pdo pdo_pgsql zip gd \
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

RUN mkdir /root/.ssh/ \
    && echo "${SSH_PRIVATE_KEY}" > /root/.ssh/id_rsa \
    && eval $(ssh-agent -s) \
    && chmod 600 /root/.ssh/id_rsa \
    && ssh-add ~/.ssh/id_rsa \
    && touch /root/.ssh/known_hosts \
    && ssh-keyscan bitbucket.org > /root/.ssh/known_hosts

COPY . ./
#COPY webserver/. /etc/apache2/sites-enabled/
RUN echo "Host bitbucket.org\n\tStrictHostKeyChecking no\n" >> /root/.ssh/config

RUN a2enmod rewrite
RUN a2enmod headers

RUN mkdir -p /app/var/cache
RUN mkdir -p /app/var/logs
RUN chown -R www-data /app/var/

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1
RUN composer global require "hirak/prestissimo:^0.3" --prefer-dist --no-progress --no-suggest --classmap-authoritative

ARG SYMFONY_SKIP_REGISTRATION=1
RUN composer install --optimize-autoloader --no-progress && composer clear-cache
EXPOSE 9000

COPY etc/infrastructure/php/ /usr/local/etc/php/

CMD ["apache2-foreground"]
