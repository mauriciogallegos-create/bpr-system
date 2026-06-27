<?php

namespace App\Http\Controllers;

use App\Models\SalaryHistory;
use App\Services\SalaryHistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryHistoryController extends Controller
{
    public function __construct(
        protected SalaryHistoryService $salaryHistoryService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->salaryHistoryService->getDataTable($request));
        }

        return view('salary-history.index');
    }

    public function create(): View
    {
        $employees = $this->salaryHistoryService->getActiveEmployees();

        return view('salary-history.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'previous_salary' => ['nullable', 'numeric', 'min:0'],
            'new_salary' => ['required', 'numeric', 'min:0'],
            'change_type' => ['required', 'string', 'in:increase,decrease,adjustment,promotion'],
            'reason' => ['required', 'string', 'max:1000'],
            'effective_date' => ['required', 'date'],
        ]);

        $this->salaryHistoryService->create($validated);

        return redirect()->route('salary-history.index')
            ->with('success', 'Salary history record created successfully.');
    }

    public function show(SalaryHistory $salaryHistory): View
    {
        $salaryHistory->load(['employee', 'approvedBy']);

        return view('salary-history.show', compact('salaryHistory'));
    }

    public function edit(SalaryHistory $salaryHistory): View
    {
        $employees = $this->salaryHistoryService->getActiveEmployees();

        return view('salary-history.edit', compact('salaryHistory', 'employees'));
    }

    public function update(Request $request, SalaryHistory $salaryHistory): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'previous_salary' => ['nullable', 'numeric', 'min:0'],
            'new_salary' => ['required', 'numeric', 'min:0'],
            'change_type' => ['required', 'string', 'in:increase,decrease,adjustment,promotion'],
            'reason' => ['required', 'string', 'max:1000'],
            'effective_date' => ['required', 'date'],
        ]);

        $this->salaryHistoryService->update($salaryHistory, $validated);

        return redirect()->route('salary-history.index')
            ->with('success', 'Salary history record updated successfully.');
    }

    public function destroy(SalaryHistory $salaryHistory): RedirectResponse
    {
        $this->salaryHistoryService->delete($salaryHistory);

        return redirect()->route('salary-history.index')
            ->with('success', 'Salary history record deleted successfully.');
    }
}
