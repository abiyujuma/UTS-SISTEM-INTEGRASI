#!/bin/bash

# Wait for MySQL to be ready
until mysql -h mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "SELECT 1"; do
  echo "Waiting for MySQL..."
  sleep 5
done

# Run migrations for both Laravel applications
echo "Running migrations for app1..."
php artisan migrate --force --path=/var/www/app1/src/database/migrations

echo "Running migrations for app2..."
php artisan migrate --force --path=/var/www/app2/src/database/migrations

echo "Migrations completed."