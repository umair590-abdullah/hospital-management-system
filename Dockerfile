FROM php:8.2-apache

# Install MySQL extension for PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy your files into Apache's web folder
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
