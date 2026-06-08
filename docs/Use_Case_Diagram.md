# Use Case Diagram for Inventory Management System

## Actors
1. **Admin**
   - Manages users and roles
   - Oversees inventory and stock management
   - Generates reports

2. **Staff**
   - Records incoming and outgoing items
   - Manages stock levels
   - Communicates with other staff via internal chat
   - Receives low stock notifications

## Use Cases
1. **User Authentication**
   - Admin and Staff can log in and log out of the system.

2. **Inventory Management**
   - Staff can add, edit, and delete inventory items.
   - Admin can oversee all inventory actions.

3. **Stock Management**
   - Staff can record incoming stock and outgoing stock.
   - System notifies Staff of low stock levels.

4. **Report Generation**
   - Admin can generate PDF and Excel reports of inventory and stock levels.

5. **Internal Chat**
   - Staff can send and receive messages to/from other staff members.

6. **Statistics Dashboard**
   - Admin and Staff can view statistics related to inventory and stock.

## Diagram
```
+----------------+          +----------------+
|     Admin      |          |     Staff      |
+----------------+          +----------------+
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        |                          |
        +--------------------------+
        |       Use Cases          |
        +--------------------------+
        |  User Authentication     |
        |  Inventory Management     |
        |  Stock Management         |
        |  Report Generation        |
        |  Internal Chat           |
        |  Statistics Dashboard     |
        +--------------------------+
```

## Summary
This Use Case Diagram outlines the interactions between the Admin and Staff users with the Inventory Management System, highlighting the key functionalities and processes involved in managing inventory and stock effectively.