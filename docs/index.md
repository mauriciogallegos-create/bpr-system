# BPR System - Software Engineering Documentation

**Business Personnel Resource (BPR)** is a complete enterprise-level Human Resource Management System built with Laravel 12 and MySQL.

## Document Index

| Document | Description |
|----------|-------------|
| [Requirements Specification](requirements.md) | Functional and non-functional requirements |
| [System Architecture](architecture.md) | Layered architecture, design patterns, technology stack |
| [Entity Relationship Diagram](erd.md) | Database schema with table relationships |
| [Use Cases](use-cases.md) | Detailed use case descriptions for all modules |

## Project Overview

- **Platform:** Web-based ERP for HR management
- **Backend:** PHP 8.2.12 / Laravel 12
- **Database:** MySQL 8 / MariaDB 10.4.32
- **Frontend:** Blade templates, Bootstrap 5, JavaScript, AJAX, Chart.js, DataTables
- **Auth:** Laravel Breeze (Blade stack with dark mode)
- **Authorization:** Spatie Laravel Permission (RBAC)

## Modules

1. **Employee Management** -- Full employee lifecycle (hire, transfer, termination)
2. **Department Management** -- Organizational structure with manager assignment
3. **Position Management** -- Job positions linked to departments
4. **Branch Management** -- Multi-branch company support
5. **Shift & Schedule** -- Work shifts and employee scheduling
6. **Attendance** -- Daily check-in/out, late/overtime tracking
7. **Leave Management** -- Leave types, requests, approval workflow
8. **Vacation Management** -- Vacation requests, balance tracking, approval workflow
9. **Training Management** -- Training programs with employee enrollment and scoring
10. **Performance Evaluation** -- Criteria-based evaluation with weighted scoring
11. **Document Management** -- Employee document uploads with types
12. **Employment History** -- Historical record of position/department changes
13. **Salary History** -- Salary change tracking with percentage analysis
14. **Reports** -- PDF and Excel exports for employees, attendance, salary, evaluations
15. **Audit Log** -- User action tracking for compliance
16. **System Settings** -- Configurable company settings
17. **User/Role Management** -- Admin panel for users, roles, and permissions

## Roles & Permissions

| Role | Description | Access Level |
|------|-------------|--------------|
| Super Admin | Full system access | All permissions |
| HR Manager | All HR operations except user/settings admin | Employees, depts, positions, branches, shifts, schedules, attendances, leaves, vacations, trainings, evaluations, reports, documents |
| HR Assistant | HR operations without delete or reports | Same as HR Manager minus delete and report permissions |
| Department Manager | Department-level oversight | View employees, manage attendance, approve leaves/vacations for dept, evaluations, reports |
| Employee | Self-service view | View own profile, attendance, leaves, vacations, trainings, evaluations |
