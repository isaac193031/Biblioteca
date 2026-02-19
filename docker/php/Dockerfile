FROM php:8.2-apache

# mod_rewrite (rotas amigáveis do MVC)
RUN a2enmod rewrite

# Extensões comuns (ajuste conforme precisar)
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev \
  && docker-php-ext-install pdo pdo_mysql zip \
  && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ajusta DocumentRoot para /public via variável do compose
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \   
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Habilita AllowOverride All para o seu /public (sem mexer no apache2.conf com sed)
COPY docker/apache/allowoverride.conf /etc/apache2/conf-available/allowoverride.conf
RUN a2enconf allowoverride

# php.ini opcional
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/biblioteca