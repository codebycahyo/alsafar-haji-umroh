#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Skrip Deploy Produksi ke Alwaysdata (Free Plan - PHP >= 8.2 + MariaDB + SSH)
# CATATAN KEAMANAN DATABASE:
# Skrip ini HANYA mengimpor db_haji_umroh.sql jika database tujuan masih kosong,
# lalu menjalankan `php artisan migrate --force` (additive) & seeder idempoten.
# TIDAK PERNAH menjalankan migrate:fresh / db:wipe / DROP TABLE.
# ==============================================================================

ACCOUNT="${ALWAYSDATA_ACCOUNT:-}"
SSH_USER="${ALWAYSDATA_SSH_USER:-$ACCOUNT}"
SSH_HOST="${ALWAYSDATA_SSH_HOST:-ssh-${ACCOUNT}.alwaysdata.net}"
DB_HOST="${ALWAYSDATA_DB_HOST:-mysql-${ACCOUNT}.alwaysdata.net}"
DB_NAME="${ALWAYSDATA_DB_NAME:-${ACCOUNT}_haji}"
DB_USER="${ALWAYSDATA_DB_USER:-$ACCOUNT}"
DB_PASS="${ALWAYSDATA_DB_PASS:-}"
APP_URL="${ALWAYSDATA_APP_URL:-https://${ACCOUNT}.alwaysdata.net}"
REMOTE_DIR="${ALWAYSDATA_REMOTE_DIR:-app-alsafar}"

if [[ -z "$ACCOUNT" || -z "$DB_PASS" ]]; then
  echo "Penggunaan:"
  echo "  ALWAYSDATA_ACCOUNT=namaakun \\"
  echo "  ALWAYSDATA_DB_NAME=namaakun_haji \\"
  echo "  ALWAYSDATA_DB_USER=namaakun \\"
  echo "  ALWAYSDATA_DB_PASS='password_db_kamu' \\"
  echo "  bash scripts/deploy-alwaysdata.sh"
  exit 1
fi

echo "==> [1/4] Build aset produksi lokal (Vite) agar node_modules tidak perlu diunggah..."
npm run build

echo "==> [2/4] Mengunggah kode aplikasi ke ${SSH_USER}@${SSH_HOST}:~/${REMOTE_DIR} ..."
rsync -az --delete \
  --exclude '.git/' \
  --exclude '.env' \
  --exclude '.env.*' \
  --exclude '!.env.example' \
  --exclude '/node_modules/' \
  --exclude '/vendor/' \
  --exclude '/tests/' \
  --exclude '/public/storage' \
  --exclude '/storage/logs/*.log' \
  --exclude '/storage/framework/cache/data/*' \
  --exclude '/storage/framework/sessions/*' \
  --exclude '/storage/framework/views/*.php' \
  ./ "${SSH_USER}@${SSH_HOST}:~/${REMOTE_DIR}/"

echo "==> [3/4] Menyiapkan Composer, .env produksi, database, migration additive, & seeder di server..."
ssh "${SSH_USER}@${SSH_HOST}" bash -s -- \
  "$REMOTE_DIR" "$APP_URL" "$DB_HOST" "$DB_NAME" "$DB_USER" "$DB_PASS" <<'EOF'
set -euo pipefail

REMOTE_DIR="$1"
APP_URL="$2"
DB_HOST="$3"
DB_NAME="$4"
DB_USER="$5"
DB_PASS="$6"

cd "$HOME/$REMOTE_DIR"

mkdir -p \
  storage/app/private \
  storage/app/public \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache

chmod -R ug+rwx storage bootstrap/cache

composer install --no-dev --optimize-autoloader --prefer-dist --no-interaction

if [[ ! -f .env ]]; then
  cp .env.example .env
fi

php -r '
$envFile = ".env";
$content = file_get_contents($envFile);
$updates = [
    "APP_ENV" => "production",
    "APP_DEBUG" => "false",
    "APP_LOCALE" => "id",
    "APP_URL" => $argv[1],
    "DB_CONNECTION" => "mysql",
    "DB_HOST" => $argv[2],
    "DB_PORT" => "3306",
    "DB_DATABASE" => $argv[3],
    "DB_USERNAME" => $argv[4],
    "DB_PASSWORD" => "\"" . addcslashes($argv[5], "\"\\$") . "\"",
    "SESSION_DRIVER" => "file",
    "CACHE_STORE" => "file",
];
foreach ($updates as $key => $val) {
    if (preg_match("/^{$key}=.*/m", $content)) {
        $content = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $content);
    } else {
        $content .= "\n{$key}={$val}";
    }
}
file_put_contents($envFile, $content);
' "$APP_URL" "$DB_HOST" "$DB_NAME" "$DB_USER" "$DB_PASS"

if ! grep -qE '^APP_KEY=base64:.+' .env; then
  php artisan key:generate --force
fi

# Cek apakah tabel awal `paket` sudah ada; jika belum, import db_haji_umroh.sql satu kali
TABLE_COUNT=$(mysql -h "$DB_HOST" -u "$DB_USER" "-p${DB_PASS}" "$DB_NAME" -N -B -e "SHOW TABLES LIKE 'paket';" | wc -l | tr -d ' ')
if [[ "$TABLE_COUNT" == "0" ]]; then
  echo "    Mengimpor database awal database/sql/db_haji_umroh.sql ..."
  mysql -h "$DB_HOST" -u "$DB_USER" "-p${DB_PASS}" --default-character-set=utf8mb4 "$DB_NAME" < database/sql/db_haji_umroh.sql
else
  echo "    Tabel awal sudah tersedia di ${DB_NAME}; melewati impor ulang SQL."
fi

php artisan migrate --force
php artisan db:seed --force
php artisan db:seed --class=JadwalDemoSeeder --force

rm -f public/storage
php artisan storage:link

php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
EOF

echo "==> [4/4] Selesai! Pastikan di panel Alwaysdata (Web > Sites):"
echo "    Web directory diarahkan ke: /${REMOTE_DIR}/public"
echo "    Situs dapat diakses di    : ${APP_URL}"
