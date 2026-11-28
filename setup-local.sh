#!/bin/sh
set -e

echo "=== 1. Creating fresh Laravel project in /tmp/laravel ==="
composer create-project laravel/laravel /tmp/laravel --no-interaction

echo "=== 2. Merging Laravel skeleton into /var/www ==="
cp -rn /tmp/laravel/. /var/www/ -f
rm -rf /tmp/laravel

echo "=== 3. Applying Docker .env configuration ==="
cp /var/www/.env.docker /var/www/.env
php artisan key:generate

echo "=== 4. Installing Filament v3 & DomPDF ==="
composer require filament/filament:"^3.0" barryvdh/laravel-dompdf --no-interaction

echo "=== 5. Installing Filament Admin Panel ==="

php artisan filament:install --panels --no-interaction

echo "=== 6. Copying custom R&A Transport application files ==="
cp -r /var/www/app_blueprint/app/* /var/www/app/
cp -r /var/www/app_blueprint/database/* /var/www/database/
cp -r /var/www/app_blueprint/resources/* /var/www/resources/

echo "=== 7. Running database migrations ==="
php artisan migrate --force

echo "=== 8. Seeding sample David Richardson September shifts & Manager account ==="
php artisan db:seed --force

echo "=== 9. Setting permissions ==="
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

echo ""
echo "=========================================================="
echo " SETUP COMPLETE!"
echo " Open http://localhost:8080/admin"
echo " Manager Login: manager@ratransport.co.uk / Password123!"
echo " Driver Login:  david@ratransport.co.uk / Password123!"
echo "=========================================================="
