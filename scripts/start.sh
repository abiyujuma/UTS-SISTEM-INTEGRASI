#!/bin/bash

# Start the Docker containers for the inventory management system
docker-compose up -d

# Wait for the services to be ready
echo "Waiting for services to be ready..."
sleep 10

# Run database migrations
./scripts/migrate.sh

# Seed the database with initial data
./scripts/seed.sh

echo "Inventory Management System is up and running!"