sequenceDiagram
    autonumber
    participant C as Client
    participant R as Route
    participant AuthController as AuthController
    participant AuditLog as AuditLog
    participant DB as Database
    
    C->>R: Request
    R->>+AuthController: register()
    Note over AuthController: Process request
    alt Uses database
      AuthController->>+AuditLog: operation()
      AuditLog->>+DB: Database query
      DB-->>-AuditLog: Return data
      AuditLog-->>-AuthController: Return result
    else Direct response
      Note over AuthController: Process without database
    end
    AuthController-->>-R: Return response
    R-->>C: Response
    
    Note over AuthController: Generic operation flow
  