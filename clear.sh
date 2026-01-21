#!/bin/sh


echo "mengoptimalkan aplikasi clear cache laravel"


php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear



php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

echo "alikasi kelar di clear cache nya"