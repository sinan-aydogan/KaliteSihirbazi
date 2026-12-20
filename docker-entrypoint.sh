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

# Run seeders if requested via environment variable.
# SEED_DATABASE=true seeds only ONCE: a marker in the persistent storage volume
# makes later restarts skip it (a container cannot change its own env vars).
# Starting once with SEED_DATABASE unset/false clears the marker, so setting
# it back to true seeds again. DEMO_MODE=true keeps seeding on every start.
SEED_MARKER=/app/storage/app/.database-seeded
if [ "$DEMO_MODE" = "true" ]; then
    echo "🌱 Demo modu: veritabanı seeder'ları çalıştırılıyor..."
    php artisan db:seed --force
elif [ "$SEED_DATABASE" = "true" ]; then
    if [ -f "$SEED_MARKER" ]; then
        echo "ℹ️  Örnek veriler daha önce yüklendi, seeder atlanıyor. Yeniden yüklemek için konteyneri bir kez SEED_DATABASE=false ile başlatın, sonra tekrar true yapın."
    else
        echo "🌱 Veritabanı seeder'ları çalıştırılıyor (tek seferlik)..."
        # Seeders are not idempotent: on a DB that already has data they fail.
        # Don't take the whole container down for that; record the attempt so
        # it is not retried on every restart.
        if ! php artisan db:seed --force; then
            echo "⚠️  Seeder tamamlanamadı (veritabanında veriler zaten olabilir). Örnek veriler yalnızca boş bir veritabanına yüklenebilir; uygulama yine de başlatılıyor."
        fi
        date > "$SEED_MARKER"
    fi
else
    rm -f "$SEED_MARKER"
fi

# Ensure the public/storage symlink exists (Spatie MediaLibrary uploads)
php artisan storage:link --force 2>/dev/null || true

# AI runs that were in progress when the previous container stopped can never finish:
# close them now instead of waiting for the scheduler to notice (worker-only /
# scheduler-only containers must not do this, they may start while another one works).
if [ "${CONTAINER_ROLE:-all}" = "all" ] || [ "${CONTAINER_ROLE:-all}" = "web" ]; then
    php artisan ai:close-lost-runs --all 2>/dev/null || true
fi

# Background processes: queue worker (notifications, e-mails) and scheduler
# (due-date scans). CONTAINER_ROLE lets a deployment split them into separate
# containers from the same image:
#   all (default) = web + worker + scheduler in this container
#   web           = web server only
#   worker        = queue worker only
#   scheduler     = scheduler only
CONTAINER_ROLE="${CONTAINER_ROLE:-all}"

run_forever() {
    # Restart the process if it exits (e.g. queue:work --max-time recycling)
    while true; do
        "$@" || true
        sleep 2
    done
}

case "$CONTAINER_ROLE" in
    worker)
        echo "⚙️  Kuyruk işçisi başlatılıyor..."
        exec php artisan queue:work --sleep=3 --tries=3 --max-time=3600
        ;;
    scheduler)
        echo "⏰ Zamanlayıcı başlatılıyor..."
        exec php artisan schedule:work
        ;;
    all)
        if [ "${QUEUE_CONNECTION:-sync}" != "sync" ]; then
            echo "⚙️  Kuyruk işçisi arka planda başlatılıyor..."
            run_forever php artisan queue:work --sleep=3 --tries=3 --max-time=3600 &
        fi
        echo "⏰ Zamanlayıcı arka planda başlatılıyor..."
        run_forever php artisan schedule:work &
        ;;
esac

# Start the application server in the foreground
SERVER_PORT="${PORT:-8000}"
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
echo "🌐 Kalite Sihirbazı http://0.0.0.0:${SERVER_PORT} adresinde dinliyor (workers=${PHP_CLI_SERVER_WORKERS})"
exec php artisan serve --host=0.0.0.0 --port="${SERVER_PORT}" --no-reload
