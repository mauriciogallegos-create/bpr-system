<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShiftRequest;
use App\Models\Shift;
use App\Services\ShiftService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function __construct(
        protected ShiftService $shiftService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->shiftService->getDataTable($request));
        }

        $shifts = Shift::paginate(15);

        return view('shifts.index', compact('shifts'));
    }

    public function create(): View
    {
        return view('shifts.create');
    }

    public function store(StoreShiftRequest $request): RedirectResponse
    {
        $this->shiftService->create($request->validated());

        return redirect()->route('shifts.index')
            ->with('success', 'Shift created successfully.');
    }

    public function show(Shift $shift): View
    {
        $shift->load('employeeSchedules.employee');

        return view('shifts.show', compact('shift'));
    }

    public function edit(Shift $shift): View
    {
        return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift): RedirectResponse
    {
        $this->shiftService->update($shift, $request->validate([
            'code' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('shifts', 'code')->ignore($shift->id)],
            'name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'tolerance_minutes' => ['nullable', 'integer', 'min:0', 'max:120'],
        ]));

        return redirect()->route('shifts.index')
            ->with('success', 'Shift updated successfully.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $this->shiftService->delete($shift);

        return redirect()->route('shifts.index')
            ->with('success', 'Shift deleted successfully.');
    }
}
