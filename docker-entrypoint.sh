#!/bin/sh
set -e

echo "🚀 Kalite Sihirbazı başlatılıyor..."

# Ensure writable directories exist
mkdir -p /app/storage/framework/cache/data \
         /app/storage/framework/sessions \
         /app/storage/framework/views \
         /app/storage/logs \
         /app/storage/app/public \
         /app/storage/media-library/temp

chmod -R 775 /app/storage 2>/dev/null || true

# Generate application key if not set (recommended: set APP_KEY as a
# persistent environment secret in production instead — a key regenerated
# on every restart invalidates existing sessions and encrypted data)
if [ -z "$APP_KEY" ]; then
    echo "APP_KEY tanımlı değil, oluşturuluyor..."
    php artisan key:generate --force
fi

# Run database migrations
echo "Veritabanı migration'ları çalıştırılıyor..."
php artisan migrate --force

# Run seeders if requested via environment variable
if [ "$SEED_DATABASE" = "true" ] || [ "$DEMO_MODE" = "true" ]; then
    echo "🌱 Veritabanı seeder'ları çalıştırılıyor..."
    php artisan db:seed --force
fi

# Ensure the public/storage symlink exists (Spatie MediaLibrary uploads)
php artisan storage:link --force 2>/dev/null || true

# Start the application server in the foreground
SERVER_PORT="${PORT:-8000}"
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
echo "🌐 Kalite Sihirbazı http://0.0.0.0:${SERVER_PORT} adresinde dinliyor (workers=${PHP_CLI_SERVER_WORKERS})"
exec php artisan serve --host=0.0.0.0 --port="${SERVER_PORT}" --no-reload
