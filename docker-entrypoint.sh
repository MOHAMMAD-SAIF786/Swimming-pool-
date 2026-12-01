#!/bin/sh
set -eu

# The container's libpq supports TLS SNI; avoid a conflicting legacy Neon endpoint option.
unset DB_ENDPOINT

storage_path="${LARAVEL_STORAGE_PATH:-/tmp/laravel-storage}"

mkdir -p \
    "$storage_path/app/private" \
    "$storage_path/app/public" \
    "$storage_path/framework/cache/data" \
    "$storage_path/framework/sessions" \
    "$storage_path/framework/views" \
    "$storage_path/logs"

exec "$@"
