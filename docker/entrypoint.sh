#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache \
         database/data

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ -z "$APP_KEY" ]; then
    if ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
        php artisan key:generate --force --no-interaction
    fi
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/data/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    [ -f "$DB_PATH" ] || touch "$DB_PATH"
fi

chown -R www-data:www-data storage bootstrap/cache database/data

# Retry migrate to allow DB container warm-up in Compose / Swarm
for i in 1 2 3 4 5; do
    if php artisan migrate --force --no-interaction; then
        php artisan db:seed --force --no-interaction || true
        break
    fi
    echo "Waiting for database ($i/5)..."
    sleep 3
done

php artisan view:cache || true

exec /usr/bin/supervisord -c /etc/supervisord.conf
