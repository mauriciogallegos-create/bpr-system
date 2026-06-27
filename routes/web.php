<?php

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\Select2Controller;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\EmploymentHistoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EvaluationCriteriaController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryHistoryController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\VacationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/kpi', [DashboardController::class, 'getKpiData'])->name('dashboard.kpi');
    Route::get('/dashboard/charts/{type}', [DashboardController::class, 'getChartData'])->name('dashboard.charts');

    Route::resource('employees', EmployeeController::class);
    Route::get('/employees/{employee}/history', [EmployeeController::class, 'history'])->name('employees.history');
    Route::get('/employees/{employee}/documents', [EmployeeController::class, 'documents'])->name('employees.documents');
    Route::get('/employees/{employee}/attendance', [EmployeeController::class, 'attendance'])->name('employees.attendance');
    Route::get('/employees/{employee}/schedule', [EmployeeController::class, 'schedule'])->name('employees.schedule');
    Route::get('/employees-export/pdf/{id}', [EmployeeController::class, 'exportPdf'])->name('employees.export-pdf');

    Route::resource('departments', DepartmentController::class);
    Route::get('/departments/{department}/positions', [DepartmentController::class, 'positions'])->name('departments.positions');

    Route::resource('positions', PositionController::class);
    Route::get('/positions/by-department/{department}', [PositionController::class, 'getByDepartment'])->name('positions.by-department');

    Route::resource('branches', BranchController::class);

    Route::resource('shifts', ShiftController::class);

    Route::resource('schedules', ScheduleController::class);

    Route::resource('attendances', AttendanceController::class);
    Route::get('/attendance/today', [AttendanceController::class, 'today'])->name('attendances.today');
    Route::get('/attendance/monthly/{year}/{month}', [AttendanceController::class, 'monthly'])->name('attendances.monthly');

    Route::resource('leave-types', LeaveTypeController::class);

    Route::resource('leaves', LeaveController::class);
    Route::patch('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::patch('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    Route::resource('vacations', VacationController::class);
    Route::patch('/vacations/{vacation}/approve', [VacationController::class, 'approve'])->name('vacations.approve');
    Route::patch('/vacations/{vacation}/reject', [VacationController::class, 'reject'])->name('vacations.reject');

    Route::resource('trainings', TrainingController::class);
    Route::post('/trainings/{training}/enroll', [TrainingController::class, 'enroll'])->name('trainings.enroll');
    Route::patch('/trainings/{training}/complete/{employee}', [TrainingController::class, 'complete'])->name('trainings.complete');

    Route::resource('evaluation-criteria', EvaluationCriteriaController::class);

    Route::resource('evaluations', EvaluationController::class);

    Route::resource('document-types', DocumentTypeController::class);

    Route::resource('employee-documents', EmployeeDocumentController::class);

    Route::resource('employment-history', EmploymentHistoryController::class)->only(['index', 'show']);

    Route::resource('salary-history', SalaryHistoryController::class)->only(['index', 'show']);

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/employees', [ReportController::class, 'employees'])->name('reports.employees');
    Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('reports/departments', [ReportController::class, 'departments'])->name('reports.departments');
    Route::get('reports/salaries', [ReportController::class, 'salaries'])->name('reports.salaries');
    Route::get('reports/evaluations', [ReportController::class, 'evaluations'])->name('reports.evaluations');
    Route::get('reports/export-pdf/{type}/{id?}', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('reports/export-excel/{type}', [ReportController::class, 'exportExcel'])->name('reports.export-excel');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::resource('admin/users', UserController::class);
    Route::resource('admin/roles', RoleController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('api')->group(function () {
        Route::get('/dashboard/kpi', [DashboardApiController::class, 'kpi'])->name('api.dashboard.kpi');
        Route::get('/dashboard/charts', [DashboardApiController::class, 'charts'])->name('api.dashboard.charts');
        Route::get('/dashboard/top-employees', [DashboardApiController::class, 'topEmployees'])->name('api.dashboard.top-employees');
        Route::get('/dashboard/activity', [DashboardApiController::class, 'recentActivities'])->name('api.dashboard.activity');
        Route::get('/select2/employees', [Select2Controller::class, 'employees'])->name('api.select2.employees');
        Route::get('/select2/departments', [Select2Controller::class, 'departments'])->name('api.select2.departments');
        Route::get('/select2/positions', [Select2Controller::class, 'positions'])->name('api.select2.positions');
        Route::get('/select2/branches', [Select2Controller::class, 'branches'])->name('api.select2.branches');
        Route::get('/select2/positions/by-department/{department}', [Select2Controller::class, 'positionsByDepartment'])->name('api.select2.positions-by-department');
        Route::get('/select2/employees/by-department/{department}', [Select2Controller::class, 'employeesByDepartment'])->name('api.select2.employees-by-department');
        Route::get('/select2/leave-types', [Select2Controller::class, 'leaveTypes'])->name('api.select2.leave-types');
        Route::get('/select2/trainings', [Select2Controller::class, 'trainings'])->name('api.select2.trainings');
        Route::get('/select2/shifts', [Select2Controller::class, 'shifts'])->name('api.select2.shifts');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');
});

require __DIR__ . '/auth.php';
