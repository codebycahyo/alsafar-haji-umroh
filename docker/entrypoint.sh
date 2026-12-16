#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

PORT="${PORT:-8080}"

# Sesuaikan port Apache dengan environment $PORT dari Render
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
  storage/app/private \
  storage/app/public \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [[ -z "${APP_KEY:-}" ]]; then
  echo "[entrypoint] PERINGATAN: APP_KEY belum diset di Environment Variables!"
fi

if [[ -n "${DB_HOST:-}" ]]; then
  echo "[entrypoint] Memeriksa dan menyiapkan database (${DB_HOST}:${DB_PORT:-3306}/${DB_DATABASE:-})..."
  php docker/bootstrap-db.php

  echo "[entrypoint] Menjalankan migration additive & seeder..."
  php artisan migrate --force
  php artisan db:seed --force
  php artisan db:seed --class=JadwalDemoSeeder --force
fi

rm -f public/storage
php artisan storage:link || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

echo "[entrypoint] Menjalankan Apache di port ${PORT}..."
exec apache2-foreground
