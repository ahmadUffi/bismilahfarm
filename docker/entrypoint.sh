#!/bin/sh
set -eu

echo "== bismilahfarm container startup =="

echo "Menunggu koneksi database..."
DB_WAIT_RETRIES="${DB_WAIT_RETRIES:-60}"
attempt=1

until php -r "
    try {
        new PDO(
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
        echo "Database tidak dapat dihubungi setelah $DB_WAIT_RETRIES percobaan."
        exit 1
    fi

    printf '.'
    attempt=$((attempt + 1))
    sleep 2
done

echo ""
echo "Database terhubung."

php artisan migrate --force

if [ "${SEED_DB:-true}" = "true" ]; then
    php artisan db:seed --force
fi

php artisan storage:link --force 2>/dev/null || true
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

echo "Menjalankan PHP-FPM..."
exec "$@"
