#!/bin/sh
set -eu

export APP_ENV=production
export APP_DEBUG=false

# The container's libpq supports TLS SNI; avoid a conflicting legacy Neon endpoint option.
unset DB_ENDPOINT

if [ -z "${AWS_ACCESS_KEY_ID:-}" ] || [ -z "${AWS_SECRET_ACCESS_KEY:-}" ]; then
    echo "Missing Filebase credentials: set AWS_ACCESS_KEY_ID and AWS_SECRET_ACCESS_KEY in the deployment environment." >&2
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

exec "$@"
