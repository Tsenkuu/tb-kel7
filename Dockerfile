FROM php:8.2-apache

WORKDIR /var/www/html

COPY index.php composer.json ./

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
