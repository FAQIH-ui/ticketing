FROM php:8.2-cli

# Install dependensi sistem & ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev zip unzip git curl \
    && docker-php-ext-install pdo pdo_mysql gd

WORKDIR /var/www

COPY . .

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# Atur permission folder storage & cache agar Laravel bisa menulis log/session
RUN chmod -R 777 storage bootstrap/cache

EXPOSE 8000

# Jalankan PHP built-in server langsung ke folder public
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "public/index.php"]