FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    python3 python3-pip python3-dev \
    default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html

RUN mkdir /python_helpers

COPY ./python_helpers/requirements.txt /python_helpers/requirements.txt

RUN pip3 install --break-system-packages --no-cache-dir -r /python_helpers/requirements.txt

COPY ./python_helpers/ /python_helpers

RUN chown -R www-data:www-data /var/www/html

COPY ./php_app/ /var/www/html

EXPOSE 9000

EXPOSE 80

RUN a2enmod rewrite

RUN a2enmod headers

COPY entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
