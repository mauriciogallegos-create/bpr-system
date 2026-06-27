<?php

namespace App\Services;

use App\Repositories\DashboardRepository;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    protected DashboardRepository $dashboardRepository;

    public function __construct(DashboardRepository $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    public function getKpiData(): array
    {
        return Cache::remember('dashboard.kpi', 300, function () {
            return $this->dashboardRepository->getKpiData();
        });
    }

    public function getAllChartData(): array
    {
        return Cache::remember('dashboard.charts', 300, function () {
            $employeesByDept = $this->dashboardRepository->getEmployeesByDepartment();
            $attendanceMonthly = $this->dashboardRepository->getAttendanceMonthly();
            $evaluationAverages = $this->dashboardRepository->getEvaluationAverages();
            $leaveDistribution = $this->dashboardRepository->getLeaveDistribution();
            $employeeStatus = $this->dashboardRepository->getEmployeeStatus();

            return [
                'employees_by_department' => [
                    'labels' => array_column($employeesByDept, 'department'),
                    'values' => array_column($employeesByDept, 'count'),
                ],
                'employee_status' => [
                    'labels' => array_keys($employeeStatus),
                    'values' => array_values($employeeStatus),
                ],
                'monthly_attendance' => [
                    'labels' => array_column($attendanceMonthly, 'label'),
                    'present' => array_column($attendanceMonthly, 'present'),
                    'late' => array_column($attendanceMonthly, 'late'),
                    'absent' => array_column($attendanceMonthly, 'absent'),
                ],
                'evaluation_scores' => [
                    'labels' => array_column($evaluationAverages, 'department'),
                    'values' => array_column($evaluationAverages, 'average'),
                ],
                'leave_types' => $leaveDistribution,
            ];
        });
    }

    public function getTopEmployees(int $limit = 5): array
    {
        return Cache::remember('dashboard.top-employees', 300, function () use ($limit) {
            $data = $this->dashboardRepository->getTopEmployees();
            $result = [];

            foreach (array_slice($data, 0, $limit) as $i => $item) {
                $employee = $item['employee'] ?? [];
                $result[] = [
                    'name' => ($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? ''),
                    'department' => $employee['department']['name'] ?? 'N/A',
                    'score' => number_format($item['average'] ?? 0, 2),
                    'avatar' => null,
                ];
            }

            return $result;
        });
    }

    public function getChartData(string $chartType): array
    {
        return match ($chartType) {
            'employees_by_department' => $this->dashboardRepository->getEmployeesByDepartment(),
            'attendance_monthly' => $this->dashboardRepository->getAttendanceMonthly(),
            'evaluation_averages' => $this->dashboardRepository->getEvaluationAverages(),
            'leave_distribution' => $this->dashboardRepository->getLeaveDistribution(),
            'top_employees' => $this->dashboardRepository->getTopEmployees(),
            default => [],
        };
    }

    public function getRecentActivities(int $limit = 10): array
    {
        return Cache::remember('dashboard.activity', 300, function () use ($limit) {
            $activities = $this->dashboardRepository->getRecentActivity();
            $result = [];

            foreach (array_slice($activities, 0, $limit) as $item) {
                $result[] = [
                    'description' => $item['description'] ?? ($item['event'] ?? 'Activity'),
                    'time' => isset($item['created_at']) ? \Carbon\Carbon::parse($item['created_at'])->diffForHumans() : '',
                    'icon' => $item['icon'] ?? 'bi-activity',
                    'color' => $item['color'] ?? 'secondary',
                ];
            }

            return $result;
        });
    }

    public function getUpcomingEvents(): array
    {
        return Cache::remember('dashboard.events', 300, function () {
            return $this->dashboardRepository->getUpcomingEvents();
        });
    }
}
