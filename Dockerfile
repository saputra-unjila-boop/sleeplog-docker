FROM php:8.2-apache

# Mengaktifkan ekstensi mysqli agar PHP bisa terhubung ke MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Menyalin seluruh kode web dari folder src ke dalam container
COPY src/ /var/www/html/

EXPOSE 80