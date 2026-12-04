#!/bin/sh
set -eu

export APP_ENV=production
export APP_DEBUG=false

# The container's libpq supports TLS SNI; avoid a conflicting legacy Neon endpoint option.
unset DB_ENDPOINT

# Vercel owns the AWS_* namespace, so Filebase settings use FILEBASE_* and the
# credentials are normalised back to AWS_* for SDK paths that read the env implicitly.
FILEBASE_ACCESS_KEY_ID="${FILEBASE_ACCESS_KEY_ID:-${AWS_ACCESS_KEY_ID:-}}"
FILEBASE_SECRET_ACCESS_KEY="${FILEBASE_SECRET_ACCESS_KEY:-${AWS_SECRET_ACCESS_KEY:-}}"
export FILEBASE_ACCESS_KEY_ID FILEBASE_SECRET_ACCESS_KEY
export AWS_ACCESS_KEY_ID="$FILEBASE_ACCESS_KEY_ID"
export AWS_SECRET_ACCESS_KEY="$FILEBASE_SECRET_ACCESS_KEY"
unset AWS_SESSION_TOKEN

if [ -z "$FILEBASE_ACCESS_KEY_ID" ] || [ -z "$FILEBASE_SECRET_ACCESS_KEY" ]; then
    echo "Missing Filebase credentials: set FILEBASE_ACCESS_KEY_ID and FILEBASE_SECRET_ACCESS_KEY in the deployment environment." >&2
    exit 1
fi

storage_path="${LARAVEL_STORAGE_PATH:-/tmp/laravel-storage}"

mkdir -p \
    "$storage_path/app/private" \
    "$storage_path/app/public" \
    "$storage_path/framework/cache/data" \
    "$storage_path/framework/sessions" \
    "$storage_path/framework/views" \
    "$storage_path/logs"

export APP_CONFIG_CACHE="$storage_path/framework/cache/config.php"
export APP_ROUTES_CACHE="$storage_path/framework/cache/routes-v7.php"

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
