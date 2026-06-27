<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(): View
    {
        return view('dashboard.index');
    }

    public function getKpiData(): JsonResponse
    {
        $kpi = $this->dashboardService->getKpiData();

        return response()->json($kpi);
    }

    public function getChartData(Request $request): JsonResponse
    {
        $chart = $this->dashboardService->getChartData($request->get('type', 'monthly'));

        return response()->json($chart);
    }
}
