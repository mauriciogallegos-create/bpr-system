# System Architecture

## BPR - Business Personnel Resource

---

## 1. Technology Stack

```
+--------------------------------------------------+
|                   FRONTEND                        |
|  Blade Templates + Bootstrap 5 + Chart.js        |
|  DataTables + SweetAlert2 + Select2 + AJAX       |
+--------------------------------------------------+
          | HTTP (AJAX/Form)
          v
+--------------------------------------------------+
|                  LARAVEL 12                       |
|  Routing (186 routes) | Middleware (auth,         |
|  permission, verified) | Form Requests (validation)|
|  Controllers (25) | Policies (12)                 |
+--------------------------------------------------+
          | Service Injection
          v
+--------------------------------------------------+
|                 SERVICE LAYER                     |
|  EmployeeService | AttendanceService              |
|  LeaveService | VacationService                   |
|  TrainingService | EvaluationService              |
|  DashboardService | ReportService                 |
|  AuditService                                     |
+--------------------------------------------------+
          | Repository Injection
          v
+--------------------------------------------------+
|               REPOSITORY LAYER                    |
|  BaseRepositoryInterface + BaseRepository         |
|  EmployeeRepository | AttendanceRepository        |
|  DepartmentRepository | LeaveRepository           |
|  VacationRepository | TrainingRepository          |
|  EvaluationRepository | PositionRepository        |
|  AuditLogRepository | DashboardRepository         |
+--------------------------------------------------+
          | Eloquent ORM
          v
+--------------------------------------------------+
|                 DATA LAYER                        |
|  25 Eloquent Models | 19 Migrations (26+ tables)  |
|  10 Functions | 11 Stored Procedures               |
|  16 Seeders (63 permissions, 5 roles, 112 emp.)   |
+--------------------------------------------------+
          |
          v
+--------------------------------------------------+
|            DATABASE (MySQL 8 / MariaDB)           |
|  bpr_system                                       |
+--------------------------------------------------+
```

---

## 2. Layered Architecture

The BPR system implements a **Repository-Service-Controller** pattern to enforce separation of concerns:

### 2.1 Controller Layer
Handles HTTP requests/responses, validation via Form Requests, and delegates business logic to Services.

- **Location:** `app/Http/Controllers/`
- **Count:** 25 controllers (including Admin, Api subdirectories)
- **Pattern:** Thin controllers -- only request handling, no business logic

### 2.2 Service Layer
Contains all business logic, orchestrates multiple repositories, enforces business rules.

- **Location:** `app/Services/`
- **Count:** 10 service classes
- **Pattern:** Single Responsibility -- each service handles one domain

| Service | Responsibilities |
|---------|-----------------|
| `EmployeeService` | Employee CRUD, tenure calc, full history retrieval |
| `AttendanceService` | Clock in/out, status determination, monthly reports |
| `LeaveService` | Leave requests, balance calculation, approval workflow |
| `VacationService` | Vacation requests, day calculation, approval workflow |
| `TrainingService` | Training CRUD, enrollment, completion scoring |
| `EvaluationService` | Evaluation creation, score calculation, rating determination |
| `DashboardService` | KPI compilation, chart data aggregation |
| `ReportService` | Report generation for PDF/Excel export |
| `AuditService` | Action logging to audit trail |
| `BaseService` | Common CRUD operations (index, show, paginate) |

### 2.3 Repository Layer
Abstracts database access, provides query encapsulation, and facilitates testing.

- **Location:** `app/Repositories/`
- **Count:** 12 repository files (1 interface + 11 implementations)
- **Pattern:** Interface-based -- `BaseRepositoryInterface` defines the contract

```php
interface BaseRepositoryInterface {
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function paginate($perPage = 15);
}
```

### 2.4 Data Layer
Eloquent Models define relationships, scopes, and attribute casting.

- **Location:** `app/Models/`
- **Count:** 25 models
- **Key Traits:** `SoftDeletes`, `HasFactory`, `HasRoles` (Spatie)

---

## 3. Database Architecture

### 3.1 Migration Strategy
- **File:** `database/migrations/` (19 files)
- **Order:** Created in dependency order (departments before employees, etc.)
- **SQL Objects:** Single migration file `2026_06_22_000015_create_sql_objects.php` creates all functions and procedures

### 3.2 Database Functions (10)

| Function | Purpose |
|----------|---------|
| `fn_calculate_tenure` | Returns employee tenure as "X years, Y months" |
| `fn_calculate_vacation_days` | Returns vacation days based on tenure (15/20/25) |
| `fn_calculate_attendance_percentage` | Returns monthly attendance % for an employee |
| `fn_employee_average_score` | Returns average evaluation score for an employee |
| `fn_department_avg_score` | Returns average evaluation score for a department |
| `fn_employee_late_count` | Returns late arrivals count for a month |
| `fn_employee_overtime_hours` | Returns overtime hours for a month |
| `fn_employee_leave_balance` | Returns remaining leave days for a leave type |
| `fn_employee_ranking` | Returns ranking position based on evaluation scores |
| `fn_salary_history_count` | Returns number of salary changes for an employee |

### 3.3 Stored Procedures (11)

| Procedure | Purpose |
|-----------|---------|
| `sp_register_employee` | Full employee creation with code generation, history logging |
| `sp_update_salary` | Salary update with percentage calc, history logging |
| `sp_register_attendance` | Attendance with auto-status, late/overtime calculation |
| `sp_request_vacation` | Vacation request with overlap and balance validation |
| `sp_approve_vacation` | Vacation approval with balance deduction |
| `sp_register_evaluation` | Evaluation with weighted scoring, rating assignment |
| `sp_dashboard_stats` | Aggregated dashboard statistics in one call |
| `sp_monthly_attendance_report` | Detailed monthly attendance per employee |
| `sp_employee_ranking` | Yearly employee ranking by evaluation scores |
| `sp_department_summary` | Yearly department performance summary |
| `sp_employee_full_history` | Complete employee journey (profile + history + salary changes) |

---

## 4. Authorization Architecture

### 4.1 RBAC with Spatie Laravel Permission

```
User --> Role --> Permissions
```

- **Permissions:** 63 granular permissions (module.action format: `employees.create`, `leaves.approve`)
- **Roles:** 5 roles with pre-configured permission sets
- **Middleware:** Custom `CheckPermission` middleware registered as `permission` alias
- **Policies:** 12 policy classes for model-level authorization

### 4.2 Permission Matrix

| Module | Super Admin | HR Manager | HR Assistant | Dept Manager | Employee |
|--------|:-----------:|:----------:|:------------:|:------------:|:--------:|
| Employees | CRUD | CRUD | CRUD | View | View |
| Departments | CRUD | CRUD | CRUD | - | - |
| Positions | CRUD | CRUD | CRUD | - | - |
| Branches | CRUD | CRUD | CRUD | - | - |
| Shifts | CRUD | CRUD | CRUD | - | - |
| Schedules | CRUD | CRUD | CRUD | - | - |
| Attendances | CRUD | CRUD | CRUD | Manage | View |
| Leaves | CRUD | CRUD | CRUD | View/Approve | View |
| Vacations | CRUD | CRUD | CRUD | View/Approve | View |
| Trainings | CRUD | CRUD | CRUD | View | View |
| Evaluations | CRUD | CRUD | CRUD | Manage | View |
| Reports | View/Export | View/Export | - | View/Export | - |
| Documents | CRUD | CRUD | CRUD | - | - |
| Users | CRUD | - | - | - | - |
| Settings | Edit/View | - | - | - | - |

---

## 5. Route Structure

- **Total Routes:** 186
- **Resource Routes:** Employees, departments, positions, branches, shifts, schedules, attendances, leave-types, leaves, vacations, trainings, evaluation-criteria, evaluations, document-types, employee-documents, users, roles
- **Custom Routes:** Approval workflows, AJAX dashboard data, Select2 API, reports, notifications
- **API Routes (prefix `api/`):** Dashboard KPI + charts, Select2 data sources
- **Auth Routes:** Laravel Breeze default auth (login, register, password reset, email verification)

---

## 6. UI Architecture

### 6.1 Layout Structure
```
app.blade.php (main layout)
  |-- navigation.blade.php (navbar)
  |-- sidebar (dynamic based on permissions)
  |-- content area
  |-- modals / notifications
```

### 6.2 Shared Components
- `sidebar-link.blade.php` -- Sidebar menu item with active state
- `kpi-card.blade.php` -- Dashboard metric card with icon and trend
- `datatable.blade.php` -- DataTable wrapper with Bootstrap styling
- `filters.blade.php` -- Reusable filter row for listings
- `modal.blade.php` -- Bootstrap modal wrapper

### 6.3 Dashboard Architecture
- **Page:** `dashboard/index.blade.php`
- **Data Loading:** AJAX call to `/api/dashboard/kpi` and `/api/dashboard/charts/{type}`
- **Charts:** 5 Chart.js charts (department distribution, status pie, attendance trend, monthly attendance, top evaluations)
- **KPI Cards:** Total employees, active employees, average salary, total payroll, pending requests

---

## 7. Data Flow Example: Leave Request

```
Employee                    Browser                    Laravel                    Database
   |                          |                          |                          |
   |  Submit Leave Form       |                          |                          |
   |------------------------->|                          |                          |
   |                          | POST /leaves             |                          |
   |                          |------------------------->|                          |
   |                          |                          | StoreLeaveRequest         |
   |                          |                          | (validation)             |
   |                          |                          |                          |
   |                          |                          | LeaveController@store    |
   |                          |                          |   -> LeaveService        |
   |                          |                          |      -> validateBalance  |
   |                          |                          |      -> checkOverlap     |
   |                          |                          |      -> create Leave     |
   |                          |                          |      -> logAudit         |
   |                          |                          |------------------------->|
   |                          |                          |                          |
   |                          |  Redirect + Flash        |                          |
   |                          |<-------------------------|                          |
   |  See "Pending" status    |                          |                          |
   |<-------------------------|                          |                          |
   |                          |                          |                          |
   |  (Later) Approver logs in|                          |                          |
   |------------------------->|  PATCH /leaves/{id}/     |                          |
   |                          |  approve                 |                          |
   |                          |------------------------->|                          |
   |                          |                          | LeaveController@approve  |
   |                          |                          |   -> LeaveService        |
   |                          |                          |      -> authorize        |
   |                          |                          |      -> update status    |
   |                          |                          |      -> logAudit         |
   |                          |                          |------------------------->|
   |                          |                          |                          |
   |  See "Approved" status   |                          |                          |
   |<-------------------------|                          |                          |
```

---

## 8. Security Architecture

- **Authentication:** Laravel Breeze with email verification
- **Authorization:** Role-based (Spatie) + Policy-based (Laravel Policies)
- **Input Validation:** Form Request classes with rules
- **SQL Injection:** Eloquent ORM + parameterized stored procedures
- **XSS:** Blade escaping (`{{ }}`)
- **CSRF:** Laravel CSRF protection on all forms
- **Password Hashing:** bcrypt via `Hash::make()`
- **Session:** File-based sessions secured with encryption
- **Soft Deletes:** Data recovery prevention
