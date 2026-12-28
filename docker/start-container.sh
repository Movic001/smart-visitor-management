#!/bin/sh
set -eu

export APP_URL="https://${RENDER_EXTERNAL_HOSTNAME:?RENDER_EXTERNAL_HOSTNAME must be set}"

php artisan config:cache
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
