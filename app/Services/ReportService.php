<?php

namespace App\Services;

use App\Exports\ReportExport;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\Leave;
use App\Models\SalaryHistory;
use App\Repositories\EmployeeRepository;
use App\Repositories\AttendanceRepository;
use App\Repositories\DepartmentRepository;
use Illuminate\Http\Request;

class ReportService
{
    protected EmployeeRepository $employeeRepository;
    protected AttendanceRepository $attendanceRepository;
    protected DepartmentRepository $departmentRepository;

    public function __construct(
        EmployeeRepository $employeeRepository,
        AttendanceRepository $attendanceRepository,
        DepartmentRepository $departmentRepository,
    ) {
        $this->employeeRepository = $employeeRepository;
        $this->attendanceRepository = $attendanceRepository;
        $this->departmentRepository = $departmentRepository;
    }

    public function generateEmployeeReport(int $id): array
    {
        $employee = $this->employeeRepository->getEmployeeWithRelations($id);

        if (!$employee) {
            return [];
        }

        $totalLeaves = $employee->leaves->count();
        $approvedLeaves = $employee->leaves->where('status', 'approved')->count();
        $totalVacations = $employee->vacations->count();
        $approvedVacations = $employee->vacations->where('status', 'approved')->count();
        $presentDays = $employee->attendances->whereIn('status', ['present', 'late'])->count();
        $absentDays = $employee->attendances->where('status', 'absent')->count();

        $averageEvaluation = $employee->evaluations->avg('overall_score');

        return [
            'employee' => $employee,
            'attendance_summary' => [
                'total_days' => $employee->attendances->count(),
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'attendance_rate' => $presentDays > 0
                    ? round(($presentDays / max($presentDays + $absentDays, 1)) * 100, 2)
                    : 0,
            ],
            'leave_summary' => [
                'total' => $totalLeaves,
                'approved' => $approvedLeaves,
            ],
            'vacation_summary' => [
                'total' => $totalVacations,
                'approved' => $approvedVacations,
            ],
            'evaluation_summary' => [
                'total' => $employee->evaluations->count(),
                'average_score' => $averageEvaluation ? round($averageEvaluation, 2) : null,
            ],
            'latest_salary' => $employee->salaryHistory->first(),
        ];
    }

    public function generateAttendanceReport(int $year, int $month): array
    {
        $records = $this->attendanceRepository->getMonthlyReport($year, $month);

        $total = $records->count();
        $present = $records->whereIn('status', ['present', 'late'])->count();
        $absent = $records->where('status', 'absent')->count();
        $late = $records->where('status', 'late')->count();

        return [
            'year' => $year,
            'month' => $month,
            'total_records' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'attendance_rate' => $total > 0
                ? round(($present / $total) * 100, 2)
                : 0,
            'records' => $records,
        ];
    }

    public function generateDepartmentReport(int $departmentId, int $year): array
    {
        $kpi = $this->departmentRepository->getDepartmentKPI($departmentId);
        $department = $kpi['department'];

        $employees = Employee::where('department_id', $departmentId)->pluck('id');

        $evaluations = Evaluation::whereIn('employee_id', $employees)
            ->whereYear('evaluation_date', $year)
            ->get();

        $totalLeaves = Leave::whereIn('employee_id', $employees)
            ->whereYear('created_at', $year)
            ->count();

        $totalSalary = Employee::where('department_id', $departmentId)->sum('salary');
        $averageSalary = $kpi['total_employees'] > 0
            ? round($totalSalary / $kpi['total_employees'], 2)
            : 0;

        return [
            'department' => $department,
            'year' => $year,
            'employees' => $kpi,
            'evaluations' => [
                'total' => $evaluations->count(),
                'average_score' => $evaluations->count() > 0
                    ? round($evaluations->avg('overall_score') ?: 0, 2)
                    : null,
            ],
            'total_leaves' => $totalLeaves,
            'salary_summary' => [
                'total' => $totalSalary,
                'average' => $averageSalary,
            ],
        ];
    }

    public function generateSalaryReport(int $year): array
    {
        $salaryChanges = SalaryHistory::whereYear('effective_date', $year)
            ->with('employee.position', 'employee.department')
            ->orderBy('effective_date', 'desc')
            ->get();

        $totalPayroll = Employee::sum('salary');

        $changesByType = $salaryChanges->groupBy('change_type')->map->count();

        return [
            'year' => $year,
            'total_payroll' => $totalPayroll,
            'average_salary' => Employee::count() > 0
                ? round($totalPayroll / Employee::count(), 2)
                : 0,
            'total_changes' => $salaryChanges->count(),
            'increases' => $changesByType['increase'] ?? 0,
            'decreases' => $changesByType['decrease'] ?? 0,
            'salary_history' => $salaryChanges,
        ];
    }

    public function getEmployeesReport(Request $request): array
    {
        $id = $request->input('employee_id');
        if ($id) {
            return $this->generateEmployeeReport($id);
        }
        return Employee::with(['position', 'department', 'branch'])->get()->toArray();
    }

    public function getAttendanceReport(Request $request): array
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);
        return $this->generateAttendanceReport((int)$year, (int)$month);
    }

    public function getDepartmentsReport(Request $request): array
    {
        $id = $request->input('department_id');
        $year = $request->input('year', now()->year);
        if ($id) {
            return $this->generateDepartmentReport((int)$id, (int)$year);
        }
        return Department::withCount('employees')->get()->toArray();
    }

    public function getSalariesReport(Request $request): array
    {
        $year = $request->input('year', now()->year);
        return $this->generateSalaryReport((int)$year);
    }

    public function getEvaluationsReport(Request $request): array
    {
        $year = $request->input('year', now()->year);
        return Evaluation::whereYear('evaluation_date', $year)
            ->with(['employee', 'evaluator'])
            ->get()
            ->toArray();
    }

    public function exportPdf(string $type, ?int $id = null)
    {
        $data = match ($type) {
            'employee' => $id ? $this->generateEmployeeReport($id) : [],
            'attendance' => $this->generateAttendanceReport((int)now()->year, (int)now()->month),
            'department' => $id ? $this->generateDepartmentReport($id, (int)now()->year) : [],
            'salary' => $this->generateSalaryReport((int)now()->year),
            default => [],
        };

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('reports.pdf.' . $type, compact('data'));

        return $pdf->download("report_{$type}.pdf");
    }

    public function exportExcel(string $type, Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReportExport($type, $request),
            "report_{$type}.xlsx"
        );
    }
}
