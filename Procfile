web: php -S 0.0.0.0:$PORT -t /app/public
after_deploy: cd /app && php artisan migrate --force && php artisan db:seed --class=MainanSeeder --force
