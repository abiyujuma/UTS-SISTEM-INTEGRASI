# Inventory Management System

## Overview
The Inventory Management System is a web application designed to manage inventory, track stock levels, and facilitate communication between users. It provides features for item recording, stock management, report generation, and low stock notifications, all while ensuring a user-friendly experience.

## Features
- **Item Recording**: Easily add and manage inventory items.
- **Stock Management**: Track stock levels for each item and manage incoming and outgoing items.
- **Report Generation**: Generate reports in PDF and Excel formats for inventory and stock levels.
- **Low Stock Notifications**: Receive alerts when stock levels fall below a specified threshold.
- **Internal Chat**: Communicate with other users within the application.
- **Statistics Dashboard**: View key metrics and statistics related to inventory and stock.
- **User Authentication**: Secure login and registration for users.
- **Role Management**: Differentiate between Admin and Staff roles for access control.

## Architecture
The application is built using a containerized architecture with Docker and Docker Compose. The architecture includes:
- **Traefik**: A modern reverse proxy and load balancer for routing requests to the appropriate Laravel instances.
- **Laravel Instances**: Two separate instances of the Laravel application for load balancing and redundancy.
- **MySQL**: A relational database for storing inventory data.
- **Redis**: An in-memory data structure store used for caching and session management.

## Getting Started
To get started with the Inventory Management System, follow these steps:

1. **Clone the Repository**:
   ```
   git clone <repository-url>
   cd inventory-management-system
   ```

2. **Build and Run the Application**:
   ```
   docker-compose up -d
   ```

3. **Access the Application**:
   Open your web browser and navigate to `http://localhost`.

4. **Database Migration**:
   Run the following command to set up the database:
   ```
   docker-compose exec app1 php artisan migrate
   ```

5. **Seed the Database** (optional):
   To populate the database with initial data, run:
   ```
   docker-compose exec app1 php artisan db:seed
   ```

## Documentation
For detailed documentation, refer to the following files:
- [Entity-Relationship Diagram (ERD)](ERD.md)
- [Use Case Diagram](Use_Case_Diagram.md)
- [Flowchart](Flowchart.md)
- [Load Balancing Architecture](Load_Balancing_Architecture.md)

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for more details.