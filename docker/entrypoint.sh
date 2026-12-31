#!/bin/sh
set -e

PORT="${PORT:-80}"
export PORT

# Render nginx config with runtime PORT
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

# Ensure runtime writable directories exist
mkdir -p \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    /run/nginx
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Cache config/routes/views using runtime env vars (do not crash container if DB is unreachable at boot)
if [ -n "${APP_KEY}" ]; then
    php artisan config:cache --no-interaction || true
    php artisan route:cache --no-interaction || true
    php artisan view:cache --no-interaction || true
fi

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g 'daemon off;'
