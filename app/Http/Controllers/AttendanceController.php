<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->attendanceService->getDataTable($request));
        }

        $attendances = Attendance::with('employee')->paginate(15);

        return view('attendances.index', compact('attendances'));
    }

    public function create(): View
    {
        $employees = $this->attendanceService->getActiveEmployees();

        return view('attendances.create', compact('employees'));
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $this->attendanceService->create($request->validated());

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record created successfully.');
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['employee', 'registeredBy']);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance): View
    {
        $employees = $this->attendanceService->getActiveEmployees();

        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i', 'after_or_equal:check_in'],
            'status' => ['required', 'string', 'in:present,absent,late,permission,holiday'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->attendanceService->update($attendance, $validated);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $this->attendanceService->delete($attendance);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'string', 'in:present,absent,late,permission,holiday'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->attendanceService->register($validated);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance registered successfully.');
    }

    public function today(): JsonResponse
    {
        $attendances = $this->attendanceService->getToday();

        return response()->json($attendances);
    }

    public function monthly(int $year, int $month): JsonResponse
    {
        $attendances = $this->attendanceService->getMonthly($year, $month);

        return response()->json($attendances);
    }
}
