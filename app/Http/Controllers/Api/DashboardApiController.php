<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardApiController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function kpi(): JsonResponse
    {
        try {
            $data = $this->dashboardService->getKpiData();
            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json([
                'total_employees' => 0,
                'active_employees' => 0,
                'present_today' => 0,
                'pending_leaves' => 0,
                'pending_vacations' => 0,
                'upcoming_trainings' => 0,
            ]);
        }
    }

    public function charts(): JsonResponse
    {
        try {
            return response()->json($this->dashboardService->getAllChartData());
        } catch (\Throwable $e) {
            return response()->json([
                'employees_by_department' => ['labels' => [], 'values' => []],
                'employee_status' => ['labels' => [], 'values' => []],
                'monthly_attendance' => ['labels' => [], 'present' => [], 'absent' => []],
                'evaluation_scores' => ['labels' => [], 'values' => []],
                'leave_types' => ['labels' => [], 'values' => []],
            ]);
        }
    }

    public function topEmployees(): JsonResponse
    {
        try {
            $data = $this->dashboardService->getTopEmployees();
            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json([]);
        }
    }

    public function recentActivities(): JsonResponse
    {
        try {
            return response()->json($this->dashboardService->getRecentActivities());
        } catch (\Throwable $e) {
            return response()->json([]);
        }
    }

    public function upcomingEvents(): JsonResponse
    {
        try {
            return response()->json($this->dashboardService->getUpcomingEvents());
        } catch (\Throwable $e) {
            return response()->json([]);
        }
    }
}
