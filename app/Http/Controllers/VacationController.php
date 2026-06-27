<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVacationRequest;
use App\Http\Requests\UpdateVacationStatusRequest;
use App\Models\Vacation;
use App\Services\VacationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacationController extends Controller
{
    public function __construct(
        protected VacationService $vacationService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->vacationService->getDataTable($request));
        }

        $vacations = Vacation::with('employee')->paginate(15);

        return view('vacations.index', compact('vacations'));
    }

    public function create(): View
    {
        $employees = $this->vacationService->getActiveEmployees();

        return view('vacations.create', compact('employees'));
    }

    public function store(StoreVacationRequest $request): RedirectResponse
    {
        $this->vacationService->create($request->validated());

        return redirect()->route('vacations.index')
            ->with('success', 'Vacation request created successfully.');
    }

    public function show(Vacation $vacation): View
    {
        $vacation->load(['employee', 'approvedBy', 'createdBy']);

        return view('vacations.show', compact('vacation'));
    }

    public function edit(Vacation $vacation): View
    {
        $employees = $this->vacationService->getActiveEmployees();

        return view('vacations.edit', compact('vacation', 'employees'));
    }

    public function update(Request $request, Vacation $vacation): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days_count' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->vacationService->update($vacation, $validated);

        return redirect()->route('vacations.index')
            ->with('success', 'Vacation request updated successfully.');
    }

    public function destroy(Vacation $vacation): RedirectResponse
    {
        $this->vacationService->delete($vacation);

        return redirect()->route('vacations.index')
            ->with('success', 'Vacation request deleted successfully.');
    }

    public function approve(int $id): RedirectResponse
    {
        $vacation = Vacation::findOrFail($id);
        $this->vacationService->approve($vacation);

        return redirect()->route('vacations.index')
            ->with('success', 'Vacation request approved successfully.');
    }

    public function reject(int $id, UpdateVacationStatusRequest $request): RedirectResponse
    {
        $vacation = Vacation::findOrFail($id);
        $this->vacationService->reject($vacation, $request->validated());

        return redirect()->route('vacations.index')
            ->with('success', 'Vacation request rejected.');
    }
}
