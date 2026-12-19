# API Documentation

## Project: laravel/laravel

Laravel Version: v12.74.0

Generated: 12/17/2026, 4:28:47 PM

## Table of Contents

- [web](#web)

## web

| Method | Endpoint | Handler | Description |
|--------|----------|---------|-------------|
| GET | /login | AuthController::class, 'showLogin' | List login |
| POST | /login | AuthController::class, 'login' | Create a new login |
| GET | /register | AuthController::class, 'showRegister' | List register |
| POST | /register | AuthController::class, 'register' | Create a new register |
| POST | /logout | AuthController::class, 'logout' | Create a new logout |
| GET | / | ReviewerPortalController::class, 'overview' | List resource |
| GET | /alerts | ReviewerPortalController::class, 'index' | List alerts |
| POST | /alerts | ReviewerPortalController::class, 'storeAlert' | Create a new alerts |
| PATCH | /alerts/{alert}/close | ReviewerPortalController::class, 'closeAlert' | Update a specific close |
| GET | /rules | ReviewerPortalController::class, 'rules' | List rules |
| POST | /rules | ReviewerPortalController::class, 'storeRule' | Create a new rules |
| PATCH | /rules/{rule} | ReviewerPortalController::class, 'updateRule' | Update a specific {rule} |
| GET | /audit-logs | ReviewerPortalController::class, 'auditLogs' | List audit-logs |

### GET /login

**Handler:** AuthController::class, 'showLogin'

**Description:** List login

---

### POST /login

**Handler:** AuthController::class, 'login'

**Description:** Create a new login

---

### GET /register

**Handler:** AuthController::class, 'showRegister'

**Description:** List register

---

### POST /register

**Handler:** AuthController::class, 'register'

**Description:** Create a new register

---

### POST /logout

**Handler:** AuthController::class, 'logout'

**Description:** Create a new logout

---

### GET /

**Handler:** ReviewerPortalController::class, 'overview'

**Description:** List resource

---

### GET /alerts

**Handler:** ReviewerPortalController::class, 'index'

**Description:** List alerts

---

### POST /alerts

**Handler:** ReviewerPortalController::class, 'storeAlert'

**Description:** Create a new alerts

---

### PATCH /alerts/{alert}/close

**Handler:** ReviewerPortalController::class, 'closeAlert'

**Description:** Update a specific close

---

### GET /rules

**Handler:** ReviewerPortalController::class, 'rules'

**Description:** List rules

---

### POST /rules

**Handler:** ReviewerPortalController::class, 'storeRule'

**Description:** Create a new rules

---

### PATCH /rules/{rule}

**Handler:** ReviewerPortalController::class, 'updateRule'

**Description:** Update a specific {rule}

---

### GET /audit-logs

**Handler:** ReviewerPortalController::class, 'auditLogs'

**Description:** List audit-logs

---

