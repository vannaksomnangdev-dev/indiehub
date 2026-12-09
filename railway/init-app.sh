#!/bin/bash
# Railway "Pre-Deploy Command" script. Runs before every deploy.
# Safe to run many times: migrations and seeders only add what is missing.

set -e

php artisan migrate --force

# Categories + the admin account (reads ADMIN_EMAIL / ADMIN_PASSWORD from the host variables)
php artisan db:seed --class=CategorySeeder --force
php artisan db:seed --class=AdminUserSeeder --force

# Optional demo games. Set SEED_SAMPLE_GAMES=true in Railway variables to include them.
if [ "$SEED_SAMPLE_GAMES" = "true" ]; then
    php artisan db:seed --class=GameSeeder --force
fi
