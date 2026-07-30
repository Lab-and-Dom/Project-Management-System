# Use an official PHP image with Apache web server
FROM php:8.2-apache

# Install any required PHP extensions (like PDO for database connections)
RUN docker-php-ext-install pdo pdo_mysql

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy your PHP API source code into the container
COPY . .

# Expose port 80 to match Apache's default web traffic port
EXPOSE 80
