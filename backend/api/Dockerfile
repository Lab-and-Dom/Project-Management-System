# Use an official PHP image with Apache
FROM php:8.2-apache

# Install PostgreSQL libraries
RUN apt-get update && apt-get install -y \
    libpq-dev

# Install PHP PostgreSQL extensions
RUN docker-php-ext-install pdo pdo_pgsql pgsql

# Set the working directory
WORKDIR /var/www/html

# Copy your PHP API source code
COPY . .

# Expose Apache port
EXPOSE 80