<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(): View
    {
        return view('reports.index');
    }

    public function employees(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->reportService->getEmployeesReport($request));
        }

        return view('reports.employees');
    }

    public function attendance(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->reportService->getAttendanceReport($request));
        }

        return view('reports.attendance');
    }

    public function departments(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->reportService->getDepartmentsReport($request));
        }

        return view('reports.departments');
    }

    public function salaries(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->reportService->getSalariesReport($request));
        }

        return view('reports.salaries');
    }

    public function evaluations(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->reportService->getEvaluationsReport($request));
        }

        return view('reports.evaluations');
    }

    public function exportPdf(string $type, ?int $id = null)
    {
        return $this->reportService->exportPdf($type, $id);
    }

    public function exportExcel(string $type, Request $request)
    {
        return $this->reportService->exportExcel($type, $request);
    }
}
