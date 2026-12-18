FROM php:8.2-apache

# Install MySQL support
RUN docker-php-ext-install mysqli

# Copy website files
COPY . /var/www/html/

# Configure Apache to use Render's port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000