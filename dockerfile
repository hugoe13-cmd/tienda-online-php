# Dockerfile
FROM php:8.0-apache

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       libpq-dev \
       libpng-dev \
       libonig-dev \
       libxml2-dev \
       zip \
       unzip \
       git \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Aquí apuntamos al /var/www/html/public (donde irá la app)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
 && sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN a2enmod rewrite

RUN mkdir -p ${APACHE_DOCUMENT_ROOT} \
 && chown -R www-data:www-data ${APACHE_DOCUMENT_ROOT}

# Cambiar WORKDIR para coincidir con la raíz web
WORKDIR /var/www/html/public

EXPOSE 80
CMD ["apache2-foreground"]
