FROM php:7.4-apache

# Instalar las extensiones necesarias para MySQL y PDO
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Copiar el proyecto
COPY . /var/www/html

# Apache
CMD ["apache2-foreground"]
