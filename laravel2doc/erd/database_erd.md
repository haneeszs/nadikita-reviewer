erDiagram
  auditlog {
    int id PK "Primary key"
    int actor_id FK "References actor"
    string actor_role
    string action
    string target_record
    string details
    string logged_at
  }
  detectionrule {
    int id PK "Primary key"
    string rule_code
    string rule_name
    string threshold_value
    string threshold_unit
    string default_risk_level
    boolean is_active
    datetime created_at
    datetime updated_at
  }
  user {
    int id PK "Primary key"
    string name
    string email
    string password
    datetime created_at
    datetime updated_at
  }
  welfarealert {
    int id PK "Primary key"
    string alert_code
    int child_id FK "References child"
    int staff_id FK "References staff"
    int detection_rule_id FK "References detectionrule"
    string risk_level
    string supporting_data
    string recording_ref
    string review_status
    string management_follow_up
    boolean is_false_positive
    datetime incident_occurred_at
    datetime created_at
    datetime updated_at
  }
