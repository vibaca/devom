FROM php:7.3.12-fpm-stretch

ARG SSH_PRIVATE_KEY

WORKDIR /app

RUN apt-get clean && apt-get update && apt-get install -y --no-install-recommends \
	git	\
	unzip	\
	libxml2-dev	\
	openssh-client	\
	libpq-dev
	
RUN docker-php-ext-install -j$(nproc) \
        intl \
        pgsql \
        pdo_pgsql


#RUN mkdir /root/.ssh/
RUN mkdir /root/.ssh/ \
    && echo "${SSH_PRIVATE_KEY}" > /root/.ssh/id_rsa \
    && eval $(ssh-agent -s) \
    && chmod 600 /root/.ssh/id_rsa \
    && ssh-add ~/.ssh/id_rsa \
    && touch /root/.ssh/known_hosts \
    && ssh-keyscan bitbucket.org > /root/.ssh/known_hosts

COPY . ./
RUN echo "Host bitbucket.org\n\tStrictHostKeyChecking no\n" >> /root/.ssh/config

RUN mkdir -p /app/var/cache
RUN mkdir -p /app/var/logs
RUN chown -R www-data /app/var/

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1
RUN composer global require "hirak/prestissimo" --prefer-dist --no-progress --no-suggest --classmap-authoritative \
	&& rm -rf /root/.composer/cache/*

ARG SYMFONY_SKIP_REGISTRATION=1
RUN composer install --optimize-autoloader --no-progress && composer clear-cache

RUN DEBIAN_FRONTEND=noninteractive apt-get remove --purge -y \
    autoconf \
    g++ && \
    apt-get autoclean -y && \
    apt-get --purge autoremove -y && \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
   
#EXPOSE 9000

#COPY etc/infrastructure/php/ /usr/local/etc/php/

RUN adduser -D appto
USER appto
