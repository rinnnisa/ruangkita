#!/bin/bash
mkdir -p database
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan serve --host=0.0.0.0 --port=10000