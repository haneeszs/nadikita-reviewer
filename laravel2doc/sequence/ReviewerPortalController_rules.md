sequenceDiagram
    autonumber
    participant C as Client
    participant R as Route
    participant ReviewerPortalController as ReviewerPortalController
    participant DetectionRule as DetectionRule
    participant DB as Database
    
    C->>R: Request
    R->>+ReviewerPortalController: rules()
    Note over ReviewerPortalController: Process request
    alt Uses database
      ReviewerPortalController->>+DetectionRule: operation()
      DetectionRule->>+DB: Database query
      DB-->>-DetectionRule: Return data
      DetectionRule-->>-ReviewerPortalController: Return result
    else Direct response
      Note over ReviewerPortalController: Process without database
    end
    ReviewerPortalController-->>-R: Return response
    R-->>C: Response
    
    Note over ReviewerPortalController: Generic operation flow
  