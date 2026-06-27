# Use Cases

## BPR - Business Personnel Resource

---

## 1. Actor Overview

```mermaid
graph TD
    subgraph "System Actors"
        SA[Super Admin]
        HRM[HR Manager]
        HRA[HR Assistant]
        DM[Department Manager]
        EMP[Employee]
    end

    subgraph "System"
        BPR(BPR System)
    end

    SA --> BPR
    HRM --> BPR
    HRA --> BPR
    DM --> BPR
    EMP --> BPR
```

### Actor Definitions

| Actor | Description | Privileges |
|-------|-------------|------------|
| **Super Admin** | System administrator with full access | All modules, user management, settings |
| **HR Manager** | HR department head | All HR operations, reports |
| **HR Assistant** | HR staff member | HR ops minus delete and reports |
| **Department Manager** | Heads a department | View dept employees, attendance, approve leaves/vacations |
| **Employee** | Regular staff member | View own data only |

---

## 2. Use Case Diagram

```mermaid
graph TB
    subgraph "BPR System"
        UC1("UC-01: Manage Employees")
        UC2("UC-02: Manage Departments")
        UC3("UC-03: Manage Positions")
        UC4("UC-04: Manage Branches")
        UC5("UC-05: Manage Shifts")
        UC6("UC-06: Assign Schedules")
        UC7("UC-07: Record Attendance")
        UC8("UC-08: Manage Leave Types")
        UC9("UC-09: Request Leave")
        UC10("UC-10: Approve/Reject Leave")
        UC11("UC-11: Request Vacation")
        UC12("UC-12: Approve/Reject Vacation")
        UC13("UC-13: Manage Trainings")
        UC14("UC-14: Enroll in Training")
        UC15("UC-15: Complete Training")
        UC16("UC-16: Manage Evaluation Criteria")
        UC17("UC-17: Conduct Evaluation")
        UC18("UC-18: View Reports")
        UC19("UC-19: Export Reports (PDF/Excel)")
        UC20("UC-20: Manage Users")
        UC21("UC-21: Manage Roles & Permissions")
        UC22("UC-22: View Audit Logs")
        UC23("UC-23: Configure Settings")
        UC24("UC-24: View Dashboard")
        UC25("UC-25: Manage Documents")
        UC26("UC-26: View Employment History")
        UC27("UC-27: View Salary History")
    end

    SA --> UC1 & UC2 & UC3 & UC4 & UC5 & UC6 & UC7 & UC8 & UC9 & UC10 & UC11 & UC12
    SA --> UC13 & UC14 & UC15 & UC16 & UC17 & UC18 & UC19
    SA --> UC20 & UC21 & UC22 & UC23 & UC24 & UC25 & UC26 & UC27

    HRM --> UC1 & UC2 & UC3 & UC4 & UC5 & UC6 & UC7 & UC8 & UC9 & UC10 & UC11 & UC12
    HRM --> UC13 & UC14 & UC15 & UC16 & UC17 & UC18 & UC19
    HRM --> UC24 & UC25 & UC26 & UC27

    HRA --> UC1 & UC2 & UC3 & UC4 & UC5 & UC6 & UC7 & UC8 & UC9 & UC10 & UC11 & UC12
    HRA --> UC13 & UC14 & UC15 & UC16 & UC17 & UC24 & UC25 & UC26 & UC27

    DM --> UC7 & UC10 & UC12 & UC17 & UC24
    DM -.-> UC1 & UC13 & UC18
    EMP -.-> UC9 & UC11
    EMP -.-> UC24
```

---

## 3. Detailed Use Cases

### UC-01: Manage Employees

| Field | Description |
|-------|-------------|
| **ID** | UC-01 |
| **Name** | Manage Employees |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Allows HR staff to create, view, edit, and deactivate employee records |
| **Precondition** | User is authenticated and has `employees.*` permissions |
| **Postcondition** | Employee record is created/updated/deleted in the system |

**Basic Flow:**
1. User navigates to Employees module
2. System displays list of employees with DataTable (search, sort, paginate)
3. User clicks "New Employee"
4. System shows employee creation form
5. User fills in: personal info (first name, last name, email), employment info (hire date, position, department, branch, salary), optional fields (photo, ID, address, contacts)
6. User submits form
7. System validates input via `StoreEmployeeRequest`
8. System calls `sp_register_employee` stored procedure which:
   - Generates unique employee code (EMP000001 format)
   - Inserts employee record
   - Calculates vacation days based on tenure
   - Creates employment history entry
9. System returns success with redirect

**Alternative Flows:**
- **Edit Employee:** Load existing data into form, validate changes, update via `EmployeeService`
- **View History:** Load full history tab showing employment changes and salary adjustments
- **Soft Delete:** Employee is soft-deleted (not permanently removed)
- **Duplicate email:** Validation error returned

---

### UC-02: Manage Departments

| Field | Description |
|-------|-------------|
| **ID** | UC-02 |
| **Name** | Manage Departments |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | CRUD operations for company departments |
| **Precondition** | Authenticated with `departments.*` permissions |

**Basic Flow:**
1. User navigates to Departments
2. DataTable listing of all departments
3. Create: name, code, description, manager (select from employees)
4. Edit: modify any field
5. Delete: confirm via SweetAlert2, soft delete

---

### UC-03: Manage Positions

| Field | Description |
|-------|-------------|
| **ID** | UC-03 |
| **Name** | Manage Positions |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | CRUD for job positions per department |
| **Precondition** | Departments must exist |

**Basic Flow:**
1. Create position: name, code, description, department (parent dropdown), salary range
2. Positions filtered by department via AJAX (Select2)

---

### UC-04: Manage Branches

| Field | Description |
|-------|-------------|
| **ID** | UC-04 |
| **Name** | Manage Branches |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | CRUD for company branches/locations |

---

### UC-05: Manage Shifts

| Field | Description |
|-------|-------------|
| **ID** | UC-05 |
| **Name** | Manage Shifts |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Define work shifts (start/end times, grace period) |
| **Business Logic** | Shift times used by attendance system to calculate late minutes and overtime |

---

### UC-06: Assign Schedules

| Field | Description |
|-------|-------------|
| **ID** | UC-06 |
| **Name** | Assign Schedules |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Assign shifts to employees with effective date ranges |
| **Precondition** | Shifts and Employees must exist |

---

### UC-07: Record Attendance

| Field | Description |
|-------|-------------|
| **ID** | UC-07 |
| **Name** | Record Attendance |
| **Actors** | Super Admin, HR Manager, HR Assistant, Department Manager |
| **Description** | Record daily check-in/check-out times for employees |

**Basic Flow:**
1. User navigates to Attendance
2. Select employee (or view today's attendance)
3. Enter check-in time, check-out time
4. System calls `sp_register_attendance` which:
   - Fetches employee's active schedule/shift
   - Calculates late minutes (if check-in > expected start)
   - Calculates overtime minutes (if check-out > expected end)
   - Determines status: present, late, overtime, absent
   - Inserts or updates (upsert on employee_id + date)
5. System shows attendance log with calculated statuses

**Alternative Flows:**
- **Today's View:** Quick overview of today's attendance with status badges
- **Monthly View:** Calendar-style view with monthly statistics per employee

---

### UC-08: Manage Leave Types

| Field | Description |
|-------|-------------|
| **ID** | UC-08 |
| **Name** | Manage Leave Types |
| **Actors** | Super Admin, HR Manager |
| **Description** | Configure leave categories (sick, personal, maternity, etc.) |

---

### UC-09: Request Leave

| Field | Description |
|-------|-------------|
| **ID** | UC-09 |
| **Name** | Request Leave |
| **Actors** | All employees |
| **Description** | Submit a leave request with type, dates, reason |

**Basic Flow:**
1. Employee navigates to Leaves
2. Click "New Leave Request"
3. Select leave type (from configured LeaveTypes)
4. Enter start date, end date
5. System auto-calculates days count
6. Enter reason
7. Submit
8. System validates via `StoreLeaveRequest`:
   - Days count > 0
   - No overlapping leave with same status
   - Leave balance available (via `fn_employee_leave_balance`)
9. Leave created with status "pending"
10. Notification sent to approvers

---

### UC-10: Approve/Reject Leave

| Field | Description |
|-------|-------------|
| **ID** | UC-10 |
| **Name** | Approve/Reject Leave |
| **Actors** | Super Admin, HR Manager, HR Assistant, Department Manager |
| **Description** | Review and approve or reject pending leave requests |
| **Precondition** | Leave exists with status "pending" |

**Basic Flow:**
1. Approver views pending leaves list
2. Clicks "Approve" or "Reject" (SweetAlert2 confirmation)
3. For rejection, reason is required
4. System updates leave status
5. Audit log created
6. Employee notified of the decision

---

### UC-11: Request Vacation

| Field | Description |
|-------|-------------|
| **ID** | UC-11 |
| **Name** | Request Vacation |
| **Actors** | All employees |
| **Description** | Submit vacation request with date range |

**Basic Flow:**
1. Employee navigates to Vacations
2. Click "New Vacation Request"
3. Enter start date, end date
4. System calls `sp_request_vacation` which:
   - Validates end > start date
   - Checks for overlapping approved/pending vacations
   - Checks vacation_days_available balance
   - Generates VAC code
   - Creates vacation with status "pending"
5. Employee sees remaining vacation days

---

### UC-12: Approve/Reject Vacation

| Field | Description |
|-------|-------------|
| **ID** | UC-12 |
| **Name** | Approve/Reject Vacation |
| **Actors** | Super Admin, HR Manager, HR Assistant, Department Manager |
| **Description** | Approve/reject pending vacation requests |

**Basic Flow:**
1. Approver reviews pending vacation
2. On approve: system calls `sp_approve_vacation` which:
   - Verifies status is "pending"
   - Checks available days again
   - Updates vacation status to "approved"
   - Deducts days from employee's vacation_days_available
3. On reject: status set to "rejected", reason recorded

---

### UC-13: Manage Trainings

| Field | Description |
|-------|-------------|
| **ID** | UC-13 |
| **Name** | Manage Trainings |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Create and manage training programs |

---

### UC-14: Enroll in Training

| Field | Description |
|-------|-------------|
| **ID** | UC-14 |
| **Name** | Enroll in Training |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Enroll employees in training programs |
| **Postcondition** | training_employee pivot record created with status "enrolled" |

---

### UC-15: Complete Training

| Field | Description |
|-------|-------------|
| **ID** | UC-15 |
| **Name** | Complete Training |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Mark training as completed with score and feedback |

---

### UC-16: Manage Evaluation Criteria

| Field | Description |
|-------|-------------|
| **ID** | UC-16 |
| **Name** | Manage Evaluation Criteria |
| **Actors** | Super Admin, HR Manager |
| **Description** | Define performance evaluation criteria with max scores and weights |

---

### UC-17: Conduct Evaluation

| Field | Description |
|-------|-------------|
| **ID** | UC-17 |
| **Name** | Conduct Evaluation |
| **Actors** | Super Admin, HR Manager, HR Assistant, Department Manager |
| **Description** | Evaluate employee performance across criteria |

**Basic Flow:**
1. Evaluator selects employee
2. Selects evaluation period (e.g., "2026-H1")
3. System displays all active criteria with score inputs
4. Evaluator enters score for each criterion
5. Submits
6. System calls `sp_register_evaluation` which:
   - Validates at least one score provided
   - Generates EVAL code
   - Creates evaluation header
   - Loops through criteria scores and inserts evaluation_details
   - Calculates weighted average
   - Determines rating (excellent/good/average/below_average/poor)
   - Updates evaluation with overall_score and rating
7. Evaluation visible to employee

---

### UC-18: View Reports

| Field | Description |
|-------|-------------|
| **ID** | UC-18 |
| **Name** | View Reports |
| **Actors** | Super Admin, HR Manager, Department Manager |
| **Description** | View and filter HR reports |

**Report Types:**
- Employee listing with status filter
- Monthly attendance summary per department
- Department statistics (headcount, avg salary, eval scores)
- Salary distribution and history
- Evaluation results with rankings

---

### UC-19: Export Reports (PDF/Excel)

| Field | Description |
|-------|-------------|
| **ID** | UC-19 |
| **Name** | Export Reports |
| **Actors** | Super Admin, HR Manager |
| **Description** | Export reports to PDF (dompdf) or Excel (Laravel Excel) |

---

### UC-20: Manage Users

| Field | Description |
|-------|-------------|
| **ID** | UC-20 |
| **Name** | Manage Users |
| **Actors** | Super Admin only |
| **Description** | Create, edit, activate/deactivate system user accounts |

---

### UC-21: Manage Roles & Permissions

| Field | Description |
|-------|-------------|
| **ID** | UC-21 |
| **Name** | Manage Roles & Permissions |
| **Actors** | Super Admin only |
| **Description** | Create roles, assign permissions using Spatie Laravel Permission |

---

### UC-22: View Audit Logs

| Field | Description |
|-------|-------------|
| **ID** | UC-22 |
| **Name** | View Audit Logs |
| **Actors** | Super Admin |
| **Description** | View logged user actions with filters (user, action, date range, model) |

---

### UC-23: Configure Settings

| Field | Description |
|-------|-------------|
| **ID** | UC-23 |
| **Name** | Configure Settings |
| **Actors** | Super Admin only |
| **Description** | Update company settings (name, tax ID, address, etc.) |

---

### UC-24: View Dashboard

| Field | Description |
|-------|-------------|
| **ID** | UC-24 |
| **Name** | View Dashboard |
| **Actors** | All authenticated users |
| **Description** | View KPI cards and charts with real-time data via AJAX |

**Metrics Displayed:**
- Total employees count
- Active employees count
- Average salary
- Total payroll
- Pending vacation requests
- Pending leave requests
- Current month attendance rate
- Department distribution chart (bar)
- Employee status distribution (pie)
- Monthly attendance trend (line)
- Top 5 employees by evaluation score (bar)

---

### UC-25: Manage Documents

| Field | Description |
|-------|-------------|
| **ID** | UC-25 |
| **Name** | Manage Documents |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | Upload, view, and manage employee documents with expiry tracking |

---

### UC-26: View Employment History

| Field | Description |
|-------|-------------|
| **ID** | UC-26 |
| **Name** | View Employment History |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | View chronological record of employee position/department/salary changes |

---

### UC-27: View Salary History

| Field | Description |
|-------|-------------|
| **ID** | UC-27 |
| **Name** | View Salary History |
| **Actors** | Super Admin, HR Manager, HR Assistant |
| **Description** | View employee salary changes with percentage and type (increase/decrease) |

---

## 4. Business Rules Summary

| Rule | Description | Enforced In |
|------|-------------|-------------|
| BR-01 | Employee codes auto-generate as EMP###### | `sp_register_employee` |
| BR-02 | Leave codes auto-generate as LEA########## | `LeaveService` |
| BR-03 | Vacation codes auto-generate as VAC########## | `sp_request_vacation` |
| BR-04 | Evaluation codes auto-generate as EVAL########## | `sp_register_evaluation` |
| BR-05 | Vacation days: 15 (<5yr), 20 (5-10yr), 25 (>10yr) | `fn_calculate_vacation_days` |
| BR-06 | Attendance status auto-calculated via shift comparison | `sp_register_attendance` |
| BR-07 | Cannot overlap leaves/vacations with same status | `LeaveService`, `sp_request_vacation` |
| BR-08 | Leave balance must be >= requested days | `fn_employee_leave_balance` |
| BR-09 | Vacation balance deducted on approval | `sp_approve_vacation` |
| BR-10 | Evaluation rating: >=90 excellent, >=75 good, >=60 average, >=40 below_average, <40 poor | `sp_register_evaluation` |
| BR-11 | Salary change must be positive or signal error | `sp_update_salary` |
| BR-12 | Only pending items can be approved/rejected | Policies + stored procedures |
