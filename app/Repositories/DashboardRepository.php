<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\Leave;
use App\Models\Training;
use App\Models\Vacation;
use Illuminate\Support\Facades\DB;

class DashboardRepository
{
    public function getKpiData(): array
    {
        $empStats = Employee::selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active', ['active'])
            ->first();

        $presentToday = Attendance::whereDate('date', today())->count();
        $pendingLeaves = Leave::where('status', 'pending')->count();
        $pendingVacations = Vacation::where('status', 'pending')->count();
        $upcomingTrainings = Training::where('start_date', '>=', today())
            ->where('status', 'planned')
            ->count();

        return [
            'total_employees' => (int)($empStats->total ?? 0),
            'active_employees' => (int)($empStats->active ?? 0),
            'present_today' => $presentToday,
            'pending_leaves' => $pendingLeaves,
            'pending_vacations' => $pendingVacations,
            'upcoming_trainings' => $upcomingTrainings,
        ];
    }

    public function getEmployeesByDepartment(): array
    {
        return Department::withCount('employees')
            ->get()
            ->map(fn($dept) => [
                'department' => $dept->name,
                'count' => $dept->employees_count,
            ])
            ->toArray();
    }

    public function getEmployeeStatus(): array
    {
        return Employee::selectRaw('COALESCE(status, ?) as status, COUNT(*) as count', ['unknown'])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getAttendanceMonthly(int $months = 6): array
    {
        $data = [];
        $start = now()->subMonths($months - 1)->startOfMonth();

        $rows = Attendance::select(
            DB::raw('YEAR(date) as year'),
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as present', ['present', 'late']),
            DB::raw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as late', ['late']),
            DB::raw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as absent', ['absent'])
        )
            ->where('date', '>=', $start)
            ->groupBy(DB::raw('YEAR(date)'), DB::raw('MONTH(date)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->keyBy(fn($r) => $r->year . '-' . str_pad($r->month, 2, '0', STR_PAD_LEFT));

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $key = $date->format('Y-m');
            $row = $rows->get($key);

            $data[] = [
                'month' => $key,
                'label' => $date->format('M Y'),
                'present' => (int)($row->present ?? 0),
                'late' => (int)($row->late ?? 0),
                'absent' => (int)($row->absent ?? 0),
            ];
        }

        return $data;
    }

    public function getEvaluationAverages(): array
    {
        return Department::select('departments.name as department')
            ->selectRaw('COALESCE(ROUND(AVG(e.overall_score), 2), 0) as average')
            ->leftJoin('employees as emp', 'emp.department_id', '=', 'departments.id')
            ->leftJoin('evaluations as e', function ($join) {
                $join->on('e.employee_id', '=', 'emp.id')
                     ->whereIn('e.status', ['completed', 'acknowledged']);
            })
            ->groupBy('departments.id', 'departments.name')
            ->orderBy('average', 'desc')
            ->get()
            ->toArray();
    }

    public function getLeaveDistribution(): array
    {
        $leaveTypes = Leave::select(
            DB::raw('COALESCE(lt.name, ?) as label', ['Unknown']),
            DB::raw('COUNT(*) as value')
        )
            ->leftJoin('leave_types as lt', 'lt.id', '=', 'leaves.leave_type_id')
            ->groupBy('lt.name')
            ->pluck('value', 'label')
            ->toArray();

        return [
            'labels' => array_keys($leaveTypes),
            'values' => array_values($leaveTypes),
        ];
    }

    public function getTopEmployees(): array
    {
        return Evaluation::select(
            'employee_id',
            DB::raw('AVG(overall_score) as average')
        )
            ->whereNotNull('overall_score')
            ->groupBy('employee_id')
            ->orderByDesc('average')
            ->limit(10)
            ->with('employee.department')
            ->get()
            ->toArray();
    }

    public function getRecentActivity(): array
    {
        return AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->toArray();
    }

    public function getUpcomingEvents(): array
    {
        $now = now();
        $thirtyDays = now()->addDays(30);

        $anniversaries = Employee::where('status', 'active')
            ->whereNotNull('hire_date')
            ->where(function ($q) use ($now, $thirtyDays) {
                $q->whereRaw(
                    'DATE_ADD(hire_date, INTERVAL TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) YEAR) BETWEEN ? AND ?',
                    [$now->startOfDay(), $thirtyDays->endOfDay()]
                )->orWhereRaw(
                    'DATE_ADD(DATE_ADD(hire_date, INTERVAL TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) + 1 YEAR), INTERVAL 1 YEAR) BETWEEN ? AND ?',
                    [$now->startOfDay(), $thirtyDays->endOfDay()]
                );
            })
            ->get(['id', 'first_name', 'last_name', 'hire_date'])
            ->map(fn($e) => [
                'type' => 'work_anniversary',
                'employee' => $e->full_name,
                'date' => $e->hire_date->format('Y-m-d'),
            ])
            ->toArray();

        $trainings = Training::where('start_date', '>=', $now->startOfDay())
            ->where('start_date', '<=', $thirtyDays->endOfDay())
            ->where('status', 'planned')
            ->get(['id', 'name', 'start_date'])
            ->map(fn($t) => [
                'type' => 'training',
                'title' => $t->name,
                'date' => $t->start_date->format('Y-m-d'),
            ])
            ->toArray();

        return array_merge($anniversaries, $trainings);
    }
}
