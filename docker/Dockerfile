FROM php:7.3.6-fpm-alpine

ARG SSH_PRIVATE_KEY

WORKDIR /app

RUN apk --update upgrade \
    && apk add --no-cache autoconf automake make gcc g++ icu-dev rabbitmq-c rabbitmq-c-dev postgresql-libs postgresql-dev openssh-client \
    && pecl install amqp-1.9.4 \
    && pecl install apcu-5.1.17 \
    && pecl install xdebug-2.7.0RC2 \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        opcache \
        intl \
#        pdo_mysql \
        pgsql \
        pdo_pgsql \
    && docker-php-ext-enable \
        amqp \
        apcu \
        opcache
        
#    mkdir /root/.ssh/ \
#    && echo "${SSH_PRIVATE_KEY}" > /root/.ssh/id_rsa \
#    && eval $(ssh-agent -s) \
#    && chmod 600 /root/.ssh/id_rsa \
#    && ssh-add ~/.ssh/id_rsa \
#    && touch /root/.ssh/known_hosts \
#    && ssh-keyscan bitbucket.org > /root/.ssh/known_hosts

COPY etc/infrastructure/php/ /usr/local/etc/php/
#
#RUN mkdir -p /root/.ssh && \
#    chmod 0700 /root/.ssh
#
#RUN echo "$ssh_prv_key" > /root/.ssh/id_rsa && \
#    chmod 600 /root/.ssh/id_rsa

#RUN echo "Host bitbucket.org\n\tStrictHostKeyChecking no\n" >> /root/.ssh/config
