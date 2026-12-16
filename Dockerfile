# ==============================================================================
# Stage 1: Build aset frontend (Tailwind + Alpine + Chart.js via Vite)
# ==============================================================================
FROM node:22-alpine AS assets
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY public ./public
COPY vite.config.js tailwind.config.js postcss.config.js ./
RUN npm run build

# ==============================================================================
# Stage 2: Runtime PHP 8.3 + Apache (non-root UID 1000, kompatibel Hugging Face Spaces & Render)
# ==============================================================================
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    git \
    libfreetype6-dev \
    libicu-dev \
    libjpeg62-turbo-dev \
    libonig-dev \
    libpng-dev \
    libwebp-dev \
    libzip-dev \
    unzip \
  && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
  && docker-php-ext-install -j"$(nproc)" \
    bcmath \
    gd \
    intl \
    mbstring \
    opcache \
    pdo_mysql \
    zip \
  && a2enmod rewrite headers \
  && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# User non-root UID 1000 (wajib untuk Hugging Face Spaces, aman untuk platform Docker lain)
RUN useradd -m -u 1000 user

# Arahkan DocumentRoot Apache ke /var/www/html/public dan port default 7860
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
  && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
  && sed -i 's/Listen 80/Listen 7860/' /etc/apache2/ports.conf \
  && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:7860>/' /etc/apache2/sites-available/000-default.conf \
  && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Konfigurasi batas upload PHP sesuai aturan proyek (maks 4 MB dokumen/bukti)
RUN printf "upload_max_filesize=8M\npost_max_size=10M\nmemory_limit=256M\nexpose_php=Off\n" \
  > /usr/local/etc/php/conf.d/zz-alsafar.ini

# Default environment produksi (user cukup mengisi 4 secret: APP_KEY, DB_HOST, DB_USERNAME, DB_PASSWORD)
ENV APP_NAME="Al-Safar" \
    BRAND_NAME="Al-Safar" \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=id \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=file \
    SESSION_SECURE_COOKIE=true \
    SESSION_SAME_SITE=none \
    SESSION_PARTITIONED_COOKIE=true \
    CACHE_STORE=file \
    DB_CONNECTION=mysql \
    DB_PORT=4000 \
    DB_DATABASE=db_haji_umroh \
    MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt \
    PORT=7860

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /build/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
  && mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
  && chmod +x /var/www/html/docker/entrypoint.sh \
  && chown -R user:user \
    /var/www/html \
    /etc/apache2 \
    /var/run/apache2 \
    /var/lock/apache2 \
    /var/log/apache2

USER user

EXPOSE 7860

ENTRYPOINT ["/var/www/html/docker/entrypoint.sh"]
