<?php

namespace App\Http\Controllers;

use App\Models\EmploymentHistory;
use App\Services\EmploymentHistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmploymentHistoryController extends Controller
{
    public function __construct(
        protected EmploymentHistoryService $employmentHistoryService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->employmentHistoryService->getDataTable($request));
        }

        return view('employment-history.index');
    }

    public function create(): View
    {
        $data = $this->employmentHistoryService->getFormData();

        return view('employment-history.create', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'action_type' => ['required', 'string', 'max:50'],
            'effective_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->employmentHistoryService->create($validated);

        return redirect()->route('employment-history.index')
            ->with('success', 'Employment history record created successfully.');
    }

    public function show(EmploymentHistory $employmentHistory): View
    {
        $employmentHistory->load(['employee', 'position', 'department', 'branch', 'createdBy']);

        return view('employment-history.show', compact('employmentHistory'));
    }

    public function edit(EmploymentHistory $employmentHistory): View
    {
        $data = $this->employmentHistoryService->getFormData();
        $data['employmentHistory'] = $employmentHistory;

        return view('employment-history.edit', $data);
    }

    public function update(Request $request, EmploymentHistory $employmentHistory): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'action_type' => ['required', 'string', 'max:50'],
            'effective_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->employmentHistoryService->update($employmentHistory, $validated);

        return redirect()->route('employment-history.index')
            ->with('success', 'Employment history record updated successfully.');
    }

    public function destroy(EmploymentHistory $employmentHistory): RedirectResponse
    {
        $this->employmentHistoryService->delete($employmentHistory);

        return redirect()->route('employment-history.index')
            ->with('success', 'Employment history record deleted successfully.');
    }
}
