<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeService;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $employeeService,
        protected ReportService $reportService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->employeeService->getDataTable($request));
        }

        $employees = Employee::with(['department', 'position', 'branch'])
            ->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create(): View
    {
        $data = $this->employeeService->getFormData();

        return view('employees.create', $data);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $employee = $this->employeeService->create($request->validated());

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): View
    {
        $employee->load(['position', 'department', 'branch', 'user']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $data = $this->employeeService->getFormData();
        $data['employee'] = $employee;

        return view('employees.edit', $data);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employeeService->update($employee, $request->validated());

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->employeeService->delete($employee);

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function history(int $id): View|JsonResponse
    {
        $employee = Employee::with('employmentHistory')->findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json($employee->employmentHistory);
        }

        return view('employees.history', compact('employee'));
    }

    public function documents(int $id): View|JsonResponse
    {
        $employee = Employee::with('documents.documentType')->findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json($employee->documents);
        }

        return view('employees.documents', compact('employee'));
    }

    public function attendance(int $id, Request $request): View|JsonResponse
    {
        $employee = Employee::findOrFail($id);
        $attendances = $employee->attendances()
            ->when($request->month, fn($q, $m) => $q->whereMonth('date', $m))
            ->when($request->year, fn($q, $y) => $q->whereYear('date', $y))
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($attendances);
        }

        return view('employees.attendance', compact('employee', 'attendances'));
    }

    public function schedule(int $id): View|JsonResponse
    {
        $employee = Employee::with('employeeSchedules.shift')->findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json($employee->employeeSchedules);
        }

        return view('employees.schedule', compact('employee'));
    }

    public function exportPdf(int $id)
    {
        return $this->reportService->exportPdf('employee', $id);
    }
}
