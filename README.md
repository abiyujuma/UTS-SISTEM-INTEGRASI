# Inventory Management System

## Overview
The Inventory Management System is a web application designed to help businesses manage their inventory efficiently. It provides features for item recording, stock management, tracking incoming and outgoing items, generating reports in PDF and Excel formats, and sending low stock notifications. The system also includes an internal chat feature for user communication and a statistics dashboard for monitoring inventory metrics.

## Features
- **Item Recording**: Easily add and manage inventory items.
- **Stock Management**: Track stock levels and manage stock movements.
- **Incoming and Outgoing Items**: Record transactions for items entering and leaving the inventory.
- **Report Generation**: Generate reports in PDF and Excel formats for inventory analysis.
- **Low Stock Notifications**: Receive alerts when stock levels fall below a specified threshold.
- **Internal Chat**: Communicate with other users within the application.
- **Statistics Dashboard**: Visualize key inventory metrics and trends.
- **User Authentication**: Secure login for users.
- **Role Management**: Different roles for Admin and Staff with varying permissions.

## Architecture
The application is built using a containerized architecture with Docker and Docker Compose. The architecture includes:
- **Traefik**: A modern reverse proxy and load balancer for managing incoming requests.
- **Laravel Instances**: Two instances of the Laravel application for load balancing and redundancy.
- **MySQL**: A relational database for storing inventory data.
- **Redis**: An in-memory data structure store used for caching and session management.

## Getting Started
To get started with the Inventory Management System, follow these steps:

1. **Clone the Repository**:
   ```
   git clone <repository-url>
   cd inventory-management-system
   ```

2. **Build and Start the Application**:
   ```
   docker-compose up -d
   ```

3. **Access the Application**:
   Open your web browser and navigate to `http://localhost`.

4. **Run Migrations**:
   ```
   docker-compose exec app1 php artisan migrate
   ```

5. **Seed the Database** (optional):
   ```
   docker-compose exec app1 php artisan db:seed
   ```

## Documentation
For detailed documentation, including the Entity-Relationship Diagram (ERD), Use Case Diagram, Flowchart, and Load Balancing Architecture Diagram, please refer to the `docs` directory.

## Contributing
Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is licensed under the MIT License. See the LICENSE file for more details.