#!/bin/sh
set -e
echo "Starting PHP-FPM..."
php-fpm -D
echo "Waiting for PHP-FPM..."
sleep 2
echo "Starting Nginx..."
exec nginx -g 'daemon off;'