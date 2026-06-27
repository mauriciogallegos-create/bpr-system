<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSchedule;
use App\Services\ScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        protected ScheduleService $scheduleService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->scheduleService->getDataTable($request));
        }

        $schedules = EmployeeSchedule::with(['employee', 'shift'])->paginate(15);

        return view('schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        $data = $this->scheduleService->getFormData();

        return view('schedules.create', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['boolean'],
        ]);

        $this->scheduleService->create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function show(EmployeeSchedule $schedule): View
    {
        $schedule->load(['employee', 'shift']);

        return view('schedules.show', compact('schedule'));
    }

    public function edit(EmployeeSchedule $schedule): View
    {
        $data = $this->scheduleService->getFormData();
        $data['schedule'] = $schedule;

        return view('schedules.edit', $data);
    }

    public function update(Request $request, EmployeeSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['boolean'],
        ]);

        $this->scheduleService->update($schedule, $validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(EmployeeSchedule $schedule): RedirectResponse
    {
        $this->scheduleService->delete($schedule);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
