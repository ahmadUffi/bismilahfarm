#!/bin/sh
set -e

echo "╔══════════════════════════════════════╗"
echo "║  Kandang Berkah — container startup  ║"
echo "╚══════════════════════════════════════╝"

# ── Tunggu database siap ──────────────────────────────────────
echo "► Menunggu koneksi database..."
DB_WAIT_RETRIES="${DB_WAIT_RETRIES:-60}"
attempt=1
until php -r "
    try {
        \$pdo = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        echo 'ok';
    } catch (Exception \$e) {
        exit(1);
    }
" 2>/dev/null | grep -q ok; do
    if [ "$attempt" -ge "$DB_WAIT_RETRIES" ]; then
        echo ""
        echo "✗ Database tidak dapat dihubungi setelah $DB_WAIT_RETRIES percobaan."
        exit 1
    fi

    printf '.'
    attempt=$((attempt + 1))
    sleep 2
done
echo ""
echo "✓ Database terhubung."

# ── Migrasi ──────────────────────────────────────────────────
echo "► Menjalankan migrasi..."
php artisan migrate --force
echo "✓ Migrasi selesai."

# ── Seeding (hanya jika SEED_DB=true) ────────────────────────
if [ "${SEED_DB:-false}" = "true" ]; then
    echo "► Menjalankan database seeder..."
    php artisan db:seed --force
    echo "✓ Seeding selesai."
fi

# ── Storage symlink ───────────────────────────────────────────
echo "► Membuat storage link..."
php artisan storage:link --force 2>/dev/null || true

# ── Cache Laravel ─────────────────────────────────────────────
echo "► Caching config / route / view..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "✓ Cache selesai."

# ── Permission storage ────────────────────────────────────────
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

echo "► Menjalankan PHP-FPM..."
exec "$@"
