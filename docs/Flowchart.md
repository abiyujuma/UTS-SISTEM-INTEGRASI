# Flowchart for Inventory Management System

```mermaid
graph TD;
    A[Start] --> B[User Authentication]
    B --> C{User Role}
    C -->|Admin| D[Admin Dashboard]
    C -->|Staff| E[Staff Dashboard]
    
    D --> F[Manage Inventory]
    D --> G[Generate Reports]
    D --> H[View Statistics]
    D --> I[Internal Chat]
    
    E --> J[View Inventory]
    E --> K[Update Stock]
    E --> L[Incoming Items]
    E --> M[Outgoing Items]
    E --> N[Generate Reports]
    E --> O[Internal Chat]
    
    F --> P[Add Item]
    F --> Q[Edit Item]
    F --> R[Delete Item]
    
    J --> S[Check Stock Levels]
    K --> T[Update Stock Levels]
    
    L --> U[Record Incoming Item]
    M --> V[Record Outgoing Item]
    
    N --> W[Generate PDF Report]
    N --> X[Generate Excel Report]
    
    I --> Y[Send Message]
    I --> Z[Receive Message]
    
    H --> AA[View Stock Statistics]
    H --> AB[View Transaction Statistics]
    
    AA --> AC[End]
    AB --> AC
    AC --> AD[End]
```

This flowchart outlines the key processes and interactions within the Inventory Management System, illustrating how users navigate through the application based on their roles and the functionalities available to them.