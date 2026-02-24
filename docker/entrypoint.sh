#!/bin/sh
set -e

cd /var/www/html

# Cloud Run injects the Cloud SQL socket at /cloudsql/<INSTANCE_CONNECTION_NAME>
# The DB_SOCKET env var should be set to this path in Cloud Run.

if [ -z "$APP_KEY" ]; then
    echo "WARNING: APP_KEY is not set. Generate one with: php artisan key:generate --show"
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

exec "$@"
