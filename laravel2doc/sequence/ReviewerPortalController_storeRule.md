sequenceDiagram
    autonumber
    participant C as Client
    participant R as Route
    participant ReviewerPortalController as ReviewerPortalController
    participant Model as Model
    participant DB as Database
    
    C->>R: Request
    R->>+ReviewerPortalController: storeRule()
    Note over ReviewerPortalController: Process request
    alt Uses database
      ReviewerPortalController->>+Model: operation()
      Model->>+DB: Database query
      DB-->>-Model: Return data
      Model-->>-ReviewerPortalController: Return result
    else Direct response
      Note over ReviewerPortalController: Process without database
    end
    ReviewerPortalController-->>-R: Return response
    R-->>C: Response
    
    Note over ReviewerPortalController: Generic operation flow
  