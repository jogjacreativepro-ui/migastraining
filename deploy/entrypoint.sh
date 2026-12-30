#!/bin/sh
set -eu

KEY_FILE="/var/www/html/storage/app/private/.app_key"

if [ -z "${APP_KEY:-}" ]; then
    mkdir -p /var/www/html/storage/app/private

    if [ ! -s "$KEY_FILE" ]; then
        GENERATED_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
        TMP_KEY="${KEY_FILE}.tmp.$$"
        (umask 077; printf '%s\n' "$GENERATED_KEY" > "$TMP_KEY")
        ln "$TMP_KEY" "$KEY_FILE" 2>/dev/null || true
        rm -f "$TMP_KEY"
        chown www-data:www-data "$KEY_FILE" 2>/dev/null || true
        chmod 600 "$KEY_FILE" 2>/dev/null || true
    fi

    APP_KEY="$(tr -d '\r\n' < "$KEY_FILE")"
    export APP_KEY
fi

exec "$@"
