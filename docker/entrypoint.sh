#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

PORT="${PORT:-7860}"

# Sesuaikan port Apache bila platform menyuntikkan $PORT berbeda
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

if [[ -z "${APP_KEY:-}" ]]; then
  echo "[entrypoint] APP_KEY belum diisi di Secrets; membuat APP_KEY sementara untuk sesi container ini..."
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

if [[ -n "${DB_HOST:-}" ]]; then
  echo "[entrypoint] Menyiapkan database (${DB_HOST}:${DB_PORT:-4000}/${DB_DATABASE:-db_haji_umroh})..."
  php docker/bootstrap-db.php

  echo "[entrypoint] Menjalankan migration additive & seeder..."
  php artisan migrate --force
  php artisan db:seed --force
  php artisan db:seed --class=JadwalDemoSeeder --force
else
  echo "[entrypoint] PERINGATAN: DB_HOST belum diisi di Variables/Secrets!"
fi

rm -f public/storage
php artisan storage:link || true

php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[entrypoint] Menjalankan Apache di port ${PORT}..."
exec apache2-foreground
