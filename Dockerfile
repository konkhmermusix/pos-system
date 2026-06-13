FROM php:8.2-fpm-alpine

# ដំឡើង System Dependencies សម្រាប់ GD Extension
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libwebp-dev \
    zlib-dev

# កំណត់ទម្រង់ និងដំឡើង PHP Extensions (រួមទាំង pdo_mysql និង gd)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) pdo pdo_mysql gd

WORKDIR /var/www/html
COPY . .

# ដំឡើង Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

CMD php artisan serve --host=0.0.0.0 --port=10000