#!/bin/bash
set -e

echo "Waiting for MySQL to be ready..."
until php -r "
try {
    \$pdo = new PDO('mysql:host=db;dbname=url_shortener', 'root', 'root');
    echo 'Connected';
} catch (Exception \$e) {
    exit(1);
}
" 2>/dev/null; do
    echo "MySQL is not ready yet - waiting 2 seconds..."
    sleep 2
done

echo "MySQL is ready. Running migrations..."
php /var/www/artisan migrate --force --no-interaction

echo "Fixing storage permissions..."
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

echo "Starting application..."
exec "$@"
