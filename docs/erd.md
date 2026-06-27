# Entity Relationship Diagram

## BPR - Business Personnel Resource

---

## 1. Database Overview

- **Tables:** 26+ (including Spatie permission tables)
- **Functions:** 10
- **Stored Procedures:** 11
- **Engine:** InnoDB (foreign key support)
- **Charset:** utf8mb4

---

## 2. Entity Relationship Diagram

```mermaid
erDiagram
    %% ========== ORGANIZATION STRUCTURE ==========
    DEPARTMENTS {
        int id PK
        string code UK
        string name
        text description
        int manager_id FK "nullable - references employees"
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    POSITIONS {
        int id PK
        string code UK
        string name
        text description
        int department_id FK
        decimal salary_min
        decimal salary_max
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    BRANCHES {
        int id PK
        string code UK
        string name
        string address
        string phone
        string email
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    %% ========== EMPLOYEES ==========
    EMPLOYEES {
        int id PK
        string code UK "EMP000001"
        int user_id FK "nullable"
        string first_name
        string last_name
        string email UK
        string personal_email "nullable"
        string phone "nullable"
        string mobile "nullable"
        date hire_date
        int position_id FK
        int department_id FK
        int branch_id FK
        decimal salary
        enum status "active|inactive|suspended|terminated"
        string photo "nullable"
        enum gender "M|F|other"
        date birth_date "nullable"
        string id_number "nullable"
        enum id_type "national_id|passport|driver_license"
        string nationality "nullable"
        text address "nullable"
        string emergency_contact_name "nullable"
        string emergency_contact_phone "nullable"
        string blood_type "nullable"
        int vacation_days_available
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    %% ========== EMPLOYEE RELATED ==========
    EMPLOYEE_SKILLS {
        int id PK
        int employee_id FK
        string skill_name
        enum proficiency_level "beginner|intermediate|advanced|expert"
        timestamp created_at
        timestamp updated_at
    }

    EMPLOYEE_EMERGENCY_CONTACTS {
        int id PK
        int employee_id FK
        string contact_name
        string relationship
        string phone
        string email "nullable"
        boolean is_primary
        timestamp created_at
        timestamp updated_at
    }

    %% ========== SHIFTS & SCHEDULES ==========
    SHIFTS {
        int id PK
        string name
        time start_time
        time end_time
        int grace_minutes "default 0"
        string description "nullable"
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EMPLOYEE_SCHEDULES {
        int id PK
        int employee_id FK
        int shift_id FK
        date effective_from
        date effective_to "nullable"
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    %% ========== ATTENDANCE ==========
    ATTENDANCES {
        int id PK
        int employee_id FK
        date date
        time check_in "nullable"
        time check_out "nullable"
        enum status "present|absent|late|overtime|half_day"
        int late_minutes "default 0"
        int overtime_minutes "default 0"
        time expected_check_in "nullable"
        time expected_check_out "nullable"
        text notes "nullable"
        timestamp created_at
        timestamp updated_at
        UK(employee_id, date)
    }

    %% ========== LEAVES ==========
    LEAVE_TYPES {
        int id PK
        string name
        string code UK
        text description "nullable"
        int max_days_per_year
        boolean requires_approval "default true"
        boolean is_paid "default true"
        string color "hex color"
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    LEAVES {
        int id PK
        string code UK "LEA format"
        int employee_id FK
        int leave_type_id FK
        date start_date
        date end_date
        int days_count
        text reason
        enum status "pending|approved|rejected|cancelled|taken"
        int approved_by FK "nullable"
        timestamp approved_at "nullable"
        text rejection_reason "nullable"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== VACATIONS ==========
    VACATIONS {
        int id PK
        string code UK "VAC format"
        int employee_id FK
        date start_date
        date end_date
        int days_count
        text reason
        enum status "pending|approved|rejected|cancelled"
        int approved_by FK "nullable"
        timestamp approved_at "nullable"
        text rejection_reason "nullable"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== TRAININGS ==========
    TRAININGS {
        int id PK
        string code UK
        string title
        text description "nullable"
        string provider "nullable"
        enum type "internal|external|online"
        enum status "planned|in_progress|completed|cancelled"
        date start_date
        date end_date "nullable"
        int duration_hours "nullable"
        string location "nullable"
        decimal cost "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    TRAINING_EMPLOYEE {
        int id PK
        int training_id FK
        int employee_id FK
        enum status "enrolled|in_progress|completed|failed"
        decimal score "nullable"
        text feedback "nullable"
        timestamp completed_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== EVALUATIONS ==========
    EVALUATION_CRITERIA {
        int id PK
        string name
        text description "nullable"
        decimal max_score "default 100"
        decimal weight "default 1.00"
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EVALUATIONS {
        int id PK
        string code UK "EVAL format"
        int employee_id FK
        int evaluator_id FK "references employees"
        date evaluation_date
        string period "e.g. 2026-H1"
        enum status "draft|submitted|completed|acknowledged"
        decimal overall_score "nullable"
        enum rating "excellent|good|average|below_average|poor"
        text comments "nullable"
        timestamp created_at
        timestamp updated_at
    }

    EVALUATION_DETAILS {
        int id PK
        int evaluation_id FK
        int criteria_id FK
        decimal score
        text comment "nullable"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== HISTORY ==========
    EMPLOYMENT_HISTORY {
        int id PK
        int employee_id FK
        int position_id FK "nullable"
        int department_id FK "nullable"
        int branch_id FK "nullable"
        enum action_type "hire|transfer|promotion|demotion|termination|salary_change|rehire"
        date effective_date
        json previous_data "nullable"
        json new_data "nullable"
        text reason "nullable"
        int created_by FK "nullable - references users"
        timestamp created_at
        timestamp updated_at
    }

    SALARY_HISTORY {
        int id PK
        int employee_id FK
        decimal previous_salary
        decimal new_salary
        decimal percentage_change
        enum change_type "increase|decrease|adjustment"
        text reason
        date effective_date
        int approved_by FK "nullable - references users"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== DOCUMENTS ==========
    DOCUMENT_TYPES {
        int id PK
        string name
        string code UK
        text description "nullable"
        boolean requires_expiry
        boolean is_active
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EMPLOYEE_DOCUMENTS {
        int id PK
        int employee_id FK
        int document_type_id FK
        string title
        string file_path
        string original_name
        string mime_type
        int file_size "bytes"
        date expiry_date "nullable"
        enum status "active|expired"
        text notes "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    %% ========== SYSTEM ==========
    COMPANY_SETTINGS {
        int id PK
        string key UK
        string value "nullable"
        string group
        timestamp created_at
        timestamp updated_at
    }

    NOTIFICATIONS {
        int id PK
        int user_id FK
        string type
        string title
        text message "nullable"
        string icon "nullable"
        string color "nullable"
        string url "nullable"
        boolean is_read "default false"
        timestamp created_at
        timestamp updated_at
    }

    AUDIT_LOGS {
        int id PK
        int user_id FK "nullable"
        string user_name "nullable"
        string action
        string model_type "nullable"
        int model_id "nullable"
        json old_values "nullable"
        json new_values "nullable"
        string ip_address "nullable"
        string user_agent "nullable"
        timestamp created_at
    }

    %% ========== AUTH / USERS ==========
    USERS {
        int id PK
        string username
        string email UK
        timestamp email_verified_at "nullable"
        string password
        boolean is_active
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    %% ========== SPATIE PERMISSION TABLES ==========
    PERMISSIONS {
        int id PK
        string name UK
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    ROLES {
        int id PK
        string name UK
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    MODEL_HAS_ROLES {
        int role_id FK
        string model_type
        int model_id
    }

    MODEL_HAS_PERMISSIONS {
        int permission_id FK
        string model_type
        int model_id
    }

    ROLE_HAS_PERMISSIONS {
        int permission_id FK
        int role_id FK
    }

    %% ========== RELATIONSHIPS ==========
    DEPARTMENTS ||--o{ POSITIONS : has
    DEPARTMENTS ||--o{ EMPLOYEES : contains
    DEPARTMENTS o|--|| EMPLOYEES : "managed by (manager_id)"

    POSITIONS ||--o{ EMPLOYEES : has

    BRANCHES ||--o{ EMPLOYEES : located_at

    USERS ||--o| EMPLOYEES : has_account

    EMPLOYEES ||--o{ EMPLOYEE_SKILLS : has
    EMPLOYEES ||--o{ EMPLOYEE_EMERGENCY_CONTACTS : has
    EMPLOYEES ||--o{ EMPLOYEE_SCHEDULES : has
    EMPLOYEES ||--o{ ATTENDANCES : has
    EMPLOYEES ||--o{ LEAVES : requests
    EMPLOYEES ||--o{ VACATIONS : requests
    EMPLOYEES ||--o{ TRAINING_EMPLOYEE : enrolls
    EMPLOYEES ||--o{ EVALUATIONS : "evaluated in"
    EMPLOYEES ||--o{ EVALUATIONS : "evaluates (evaluator_id)"
    EMPLOYEES ||--o{ EMPLOYMENT_HISTORY : has
    EMPLOYEES ||--o{ SALARY_HISTORY : has
    EMPLOYEES ||--o{ EMPLOYEE_DOCUMENTS : has

    SHIFTS ||--o{ EMPLOYEE_SCHEDULES : defines

    LEAVE_TYPES ||--o{ LEAVES : categorized_as

    LEAVES o|--|| EMPLOYEES : "approved by (approved_by)"

    TRAININGS ||--o{ TRAINING_EMPLOYEE : includes

    EVALUATIONS ||--o{ EVALUATION_DETAILS : contains
    EVALUATION_CRITERIA ||--o{ EVALUATION_DETAILS : scored_on

    DOCUMENT_TYPES ||--o{ EMPLOYEE_DOCUMENTS : categorizes

    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ AUDIT_LOGS : performs
```

---

## 3. Summary of Tables

| # | Table | Type | Purpose |
|---|-------|------|---------|
| 1 | `users` | Auth | User accounts for system access |
| 2 | `departments` | Org Structure | Company departments with manager |
| 3 | `positions` | Org Structure | Job positions per department |
| 4 | `branches` | Org Structure | Company branches/locations |
| 5 | `employees` | Core | Main employee data |
| 6 | `employee_skills` | Employee | Skills and proficiency levels |
| 7 | `employee_emergency_contacts` | Employee | Emergency contact information |
| 8 | `shifts` | Time Tracking | Work shift definitions |
| 9 | `employee_schedules` | Time Tracking | Employee shift assignments |
| 10 | `attendances` | Time Tracking | Daily attendance records |
| 11 | `leave_types` | Leave | Configurable leave categories |
| 12 | `leaves` | Leave | Leave requests and approvals |
| 13 | `vacations` | Vacation | Vacation requests and approvals |
| 14 | `trainings` | Training | Training program definitions |
| 15 | `training_employee` | Training | Many-to-many enrollment pivot |
| 16 | `evaluation_criteria` | Evaluation | Performance criteria definitions |
| 17 | `evaluations` | Evaluation | Evaluation headers with scores |
| 18 | `evaluation_details` | Evaluation | Per-criteria scores |
| 19 | `employment_history` | History | Employee organizational changes |
| 20 | `salary_history` | History | Employee salary changes |
| 21 | `document_types` | Document | Configurable document categories |
| 22 | `employee_documents` | Document | Employee document files |
| 23 | `company_settings` | System | Key-value configuration store |
| 24 | `notifications` | System | User notification records |
| 25 | `audit_logs` | System | User action audit trail |
| 26 | `permissions` | Auth (Spatie) | Permission definitions |
| 27 | `roles` | Auth (Spatie) | Role definitions |
| 28 | `model_has_roles` | Auth (Spatie) | User-role assignments |
| 29 | `model_has_permissions` | Auth (Spatie) | Direct user-permission assignments |
| 30 | `role_has_permissions` | Auth (Spatie) | Role-permission assignments |

---

## 4. Key Relationships

### Core Employee Relationship Graph
```
User (1:0..1) Employee
Department (1:N) Employee, Department (1:N) Position
Position (1:N) Employee
Branch (1:N) Employee
Shift (1:N) Schedule (N:1) Employee
Employee (1:N) Attendance
Employee (1:N) Leave (N:1) LeaveType
Employee (1:N) Vacation
Employee (M:N) Training via training_employee
Employee (1:N) Evaluation (as evaluatee)
Employee (1:N) Evaluation (as evaluator)
Evaluation (1:N) EvaluationDetail (N:1) EvaluationCriteria
Employee (1:N) EmploymentHistory
Employee (1:N) SalaryHistory
Employee (1:N) EmployeeDocument (N:1) DocumentType
Employee (1:N) EmployeeSkill
Employee (1:N) EmployeeEmergencyContact
User (1:N) Notification
User (1:N) AuditLog
```

### Cascade Rules
- **Departments:** If deleted, positions become orphaned (nullable FK)
- **Employees:** On delete, all related records (attendance, leaves, etc.) cascade
- **All cascades are handled at the application level** (Eloquent events) rather than DB-level cascades, to allow soft deletes

---

## 5. Indexing Strategy

| Table | Indexed Columns | Type |
|-------|----------------|------|
| `employees` | `code`, `email` | UNIQUE |
| `employees` | `department_id`, `position_id`, `branch_id`, `status` | INDEX |
| `attendances` | `(employee_id, date)` | UNIQUE COMPOSITE |
| `attendances` | `date`, `status` | INDEX |
| `leaves` | `code` | UNIQUE |
| `leaves` | `employee_id`, `status`, `start_date` | INDEX |
| `vacations` | `code` | UNIQUE |
| `vacations` | `employee_id`, `status`, `start_date` | INDEX |
| `evaluations` | `code` | UNIQUE |
| `evaluations` | `employee_id`, `evaluation_date`, `status` | INDEX |
| `evaluation_details` | `(evaluation_id, criteria_id)` | UNIQUE COMPOSITE |
| `audit_logs` | `created_at`, `user_id`, `model_type` | INDEX |
| `employment_history` | `employee_id`, `effective_date` | INDEX |
| `salary_history` | `employee_id`, `effective_date` | INDEX |
