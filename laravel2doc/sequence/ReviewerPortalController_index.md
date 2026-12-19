sequenceDiagram
    autonumber
    participant C as Client
    participant R as Route
    participant ReviewerPortalController as ReviewerPortalController
    participant DetectionRule as DetectionRule
    participant DB as Database
    
    C->>R: GET /resource
    R->>+ReviewerPortalController: index()
    ReviewerPortalController->>+DetectionRule: all() / get() / paginate()
    DetectionRule->>+DB: SELECT * FROM table
    DB-->>-DetectionRule: Return records
    DetectionRule-->>-ReviewerPortalController: Collection of models
    ReviewerPortalController-->>-R: Return JSON response
    R-->>C: 200 OK with data
    
    Note over ReviewerPortalController,DetectionRule: This sequence retrieves a list of resources
  