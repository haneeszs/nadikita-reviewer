sequenceDiagram
    autonumber
    participant C as Client
    participant R as Route
    participant ReviewerPortalController as ReviewerPortalController
    participant AuditLog as AuditLog
    participant DB as Database
    
    C->>R: Request
    R->>+ReviewerPortalController: storeAlert()
    Note over ReviewerPortalController: Process request
    alt Uses database
      ReviewerPortalController->>+AuditLog: operation()
      AuditLog->>+DB: Database query
      DB-->>-AuditLog: Return data
      AuditLog-->>-ReviewerPortalController: Return result
    else Direct response
      Note over ReviewerPortalController: Process without database
    end
    ReviewerPortalController-->>-R: Return response
    R-->>C: Response
    
    Note over ReviewerPortalController: Generic operation flow
  