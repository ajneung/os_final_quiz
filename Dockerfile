FROM php:8.2-apache

# Install necessary extensions for MariaDB interaction
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable apache rewrite module (useful for any routing if needed later)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html
