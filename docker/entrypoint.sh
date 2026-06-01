#!/bin/sh
set -e

cd /var/www/html

if [ -z "$APP_KEY" ]; then
  echo "APP_KEY is required. Generate with: php artisan key:generate --show"
  exit 1
fi

php artisan config:clear 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan storage:link --force 2>/dev/null || true

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  php artisan migrate --force --no-interaction
fi

exec "$@"
