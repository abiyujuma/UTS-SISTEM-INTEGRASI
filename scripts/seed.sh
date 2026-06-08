#!/bin/bash

# Seed the database with initial data

# Run the Laravel artisan command to seed the database
php artisan migrate --seed

echo "Database seeded successfully."