# Software Requirements Specification

## BPR - Business Personnel Resource

---

## 1. Introduction

### 1.1 Purpose
This document specifies the functional and non-functional requirements for the Business Personnel Resource (BPR) system, a comprehensive Human Resource Management platform designed to manage employee lifecycles, attendance, leaves, vacations, training, performance evaluations, and reporting.

### 1.2 Scope
The BPR system is a web-based ERP-style application for organizations to manage their human capital. It covers employee data management, time tracking, Leave management, training administration, performance evaluation, document management, and reporting with PDF/Excel export capabilities.

### 1.3 Definitions
- **Employee:** A person registered in the system with a work contract
- **Attendance:** Daily record of employee check-in/check-out times
- **Leave:** Time off requested by an employee (sick, personal, etc.)
- **Vacation:** Annual paid time off
- **Training:** Internal or external training program
- **Evaluation:** Periodic performance review with criteria-based scoring
- **RBAC:** Role-Based Access Control

---

## 2. Functional Requirements

### FR-01: Employee Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-01.1 | System shall allow creating employees with personal, professional, and contact information | High |
| FR-01.2 | System shall auto-generate unique employee codes (EMP000001 format) | High |
| FR-01.3 | System shall support employee photo upload | Medium |
| FR-01.4 | System shall allow editing employee information | High |
| FR-01.5 | System shall support soft deletion of employees | High |
| FR-01.6 | System shall display employee full history (employment + salary changes) | Medium |
| FR-01.7 | System shall support employee statuses: active, inactive, suspended, terminated | High |
| FR-01.8 | System shall calculate employee tenure automatically | Low |
| FR-01.9 | System shall track emergency contacts per employee | Medium |
| FR-01.10 | System shall track employee skills | Medium |

### FR-02: Department Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-02.1 | System shall allow CRUD operations for departments | High |
| FR-02.2 | System shall allow assigning a manager to each department | High |
| FR-02.3 | System shall display positions within a department | Medium |

### FR-03: Position Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-03.1 | System shall allow CRUD operations for positions | High |
| FR-03.2 | Positions shall be linked to a department | High |
| FR-03.3 | System shall filter positions by department | Medium |

### FR-04: Branch Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-04.1 | System shall allow CRUD operations for company branches | High |
| FR-04.2 | Branches shall have address and contact information | Medium |

### FR-05: Shift & Schedule Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-05.1 | System shall allow defining work shifts with start/end times | High |
| FR-05.2 | System shall support grace minutes configuration | Medium |
| FR-05.3 | System shall allow assigning schedules to employees | High |
| FR-05.4 | Schedules shall have effective date ranges | Medium |

### FR-06: Attendance Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-06.1 | System shall record daily check-in and check-out times | High |
| FR-06.2 | System shall automatically calculate status: present, late, overtime, absent | High |
| FR-06.3 | System shall calculate late minutes and overtime minutes automatically | High |
| FR-06.4 | System shall show today's attendance overview | Medium |
| FR-06.5 | System shall show monthly attendance with statistics | Medium |
| FR-06.6 | System shall calculate attendance percentage per employee | Medium |

### FR-07: Leave Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-07.1 | System shall support configurable leave types (sick, personal, etc.) | High |
| FR-07.2 | Each leave type shall have max days per year | High |
| FR-07.3 | Employees shall be able to request leave | High |
| FR-07.4 | Leaves shall require approval workflow (approve/reject) | High |
| FR-07.5 | System shall track remaining leave balance | Medium |
| FR-07.6 | System shall prevent overlapping leave requests | Medium |

### FR-08: Vacation Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-08.1 | System shall calculate available vacation days based on tenure | High |
| FR-08.2 | Employees shall be able to request vacation | High |
| FR-08.3 | Vacations shall require approval workflow (approve/reject) | High |
| FR-08.4 | System shall auto-generate vacation codes (VAC format) | Medium |
| FR-08.5 | Vacation days shall be deducted from available balance on approval | High |
| FR-08.6 | System shall prevent overlapping vacation requests | Medium |

### FR-09: Training Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-09.1 | System shall allow creating training programs with details | High |
| FR-09.2 | System shall allow enrolling employees in trainings | High |
| FR-09.3 | System shall track training completion with score and feedback | High |
| FR-09.4 | Trainings shall have status: planned, in_progress, completed, cancelled | Medium |

### FR-10: Performance Evaluation
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-10.1 | System shall support configurable evaluation criteria with weights | High |
| FR-10.2 | Evaluations shall score employees across multiple criteria | High |
| FR-10.3 | System shall auto-calculate overall score and rating | High |
| FR-10.4 | Rating scale: excellent (>=90), good (>=75), average (>=60), below_average (>=40), poor (<40) | High |
| FR-10.5 | System shall auto-generate evaluation codes (EVAL format) | Medium |
| FR-10.6 | Evaluations shall have statuses: draft, submitted, completed, acknowledged | Medium |

### FR-11: Document Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-11.1 | System shall support configurable document types | Medium |
| FR-11.2 | Employees shall have documents uploaded and tracked | Medium |
| FR-11.3 | Documents shall track expiry dates | Low |

### FR-12: Employment & Salary History
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-12.1 | System shall automatically record employment history changes | High |
| FR-12.2 | System shall track salary changes with percentage increase/decrease | High |
| FR-12.3 | History shall be viewable per employee | Medium |

### FR-13: Reporting
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-13.1 | System shall provide employee listing reports | Medium |
| FR-13.2 | System shall provide attendance reports | Medium |
| FR-13.3 | System shall provide department summary reports | Medium |
| FR-13.4 | System shall provide salary reports | Medium |
| FR-13.5 | System shall provide evaluation reports | Medium |
| FR-13.6 | System shall export reports to PDF | Medium |
| FR-13.7 | System shall export reports to Excel | Medium |

### FR-14: Dashboard
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-14.1 | Dashboard shall display KPI cards (total employees, active, avg salary, payroll) | High |
| FR-14.2 | Dashboard shall show charts (department distribution, status, attendance trends) | High |
| FR-14.3 | Dashboard shall show top employees by evaluation score | Medium |
| FR-14.4 | Dashboard data shall load via AJAX for responsiveness | High |

### FR-15: Audit Log
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-15.1 | System shall log all significant user actions | Medium |
| FR-15.2 | Audit logs shall be viewable with filters | Low |

### FR-16: User & Role Management
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-16.1 | System shall allow CRUD for user accounts | High |
| FR-16.2 | System shall support role-based permissions | High |
| FR-16.3 | Permissions shall be granular (per-module, per-action) | High |

### FR-17: System Settings
| ID | Requirement | Priority |
|----|-------------|----------|
| FR-17.1 | System settings shall be configurable via admin panel | Medium |
| FR-17.2 | Settings shall include company name, tax ID, address, etc. | Medium |

---

## 3. Non-Functional Requirements

| ID | Requirement | Description |
|----|-------------|-------------|
| NFR-01 | Performance | Page load should be <3 seconds for standard operations |
| NFR-02 | Scalability | System should handle up to 10,000 employees and 500,000 attendance records |
| NFR-03 | Security | Passwords hashed with bcrypt; all actions authorized via RBAC |
| NFR-04 | Usability | Clean Bootstrap 5 UI with dark mode, DataTables for listings |
| NFR-05 | Maintainability | Repository + Service pattern for separation of concerns |
| NFR-06 | Reliability | Database transactions for critical operations; soft deletes to prevent data loss |
| NFR-07 | Availability | Web-based; accessible from any modern browser |
| NFR-08 | Data Integrity | Foreign key constraints; cascading deletes where appropriate |
| NFR-09 | Auditability | All changes to employee data logged in audit trail |
| NFR-10 | Extensibility | Modular architecture allows adding new modules without affecting existing ones |

---

## 4. Constraints

- **Backend:** Laravel 12, PHP 8.2+
- **Database:** MySQL 8 / MariaDB 10.4+
- **Frontend:** Blade, Bootstrap 5, vanilla JavaScript with AJAX
- **Server:** XAMPP environment on Windows
- **No MongoDB, Firebase, or SQLite**

---

## 5. Assumptions & Dependencies

- Users have modern browsers with JavaScript enabled
- The organization has one or more HR staff to manage the system
- Employees may or may not have individual user accounts
- The system time follows the server timezone for attendance calculations
- Vacation day calculation follows the configured rules (15/20/25 days based on tenure)
