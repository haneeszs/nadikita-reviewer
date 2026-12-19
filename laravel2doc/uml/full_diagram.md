classDiagram
  class AuditLog {
    +actor_id
    +actor_role
    +action
    +target_record
    +details
    +logged_at
  }
  class DetectionRule {
    +rule_code
    +rule_name
    +threshold_value
    +threshold_unit
    +default_risk_level
    +is_active
  }
  class User {
    +name
    +email
    +password
  }
  class WelfareAlert {
    +alert_code
    +child_id
    +staff_id
    +detection_rule_id
    +risk_level
    +supporting_data
    +recording_ref
    +review_status
    +management_follow_up
    +is_false_positive: boolean
    +incident_occurred_at: datetime
  }
  class AuthController {
    <<Controller>>
    +showLogin()
    +login(Request $request)
    +showRegister()
    +register(Request $request)
    +logout(Request $request)
  }
  class Controller {
    <<Controller>>
  }
  class ReviewerPortalController {
    <<Controller>>
    +overview()
    +index(Request $request)
    +storeAlert(Request $request)
    +closeAlert(WelfareAlert $alert)
    +rules()
    +storeRule(Request $request)
    +updateRule(Request $request, DetectionRule $rule)
    +auditLogs(Request $request)
  }
