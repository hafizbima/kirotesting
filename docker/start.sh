#!/bin/sh
set -e

# Wait for DB (optional, Railway handles this)
echo "Starting DBC Cup application..."

# Generate app key if not set
if [ -z "$APP_KEY" ]; then
    echo "Generating application key..."
    php artisan key:generate --no-interaction
fi

# Laravel optimizations
echo "Caching configuration..."
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

# Run migrations
echo "Running database migrations..."
php artisan migrate --force --no-interaction

# Create storage symlink if needed
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

echo "Starting PHP-FPM..."
php-fpm -D

echo "Starting Nginx..."
exec nginx -g "daemon off;"
