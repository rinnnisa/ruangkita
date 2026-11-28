#!/bin/bash
mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
touch database/database.sqlite
chmod -R 777 database storage bootstrap/cache

php artisan migrate:fresh --seed --force
php artisan serve --host=0.0.0.0 --port=7860