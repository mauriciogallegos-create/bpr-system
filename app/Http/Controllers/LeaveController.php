<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveStatusRequest;
use App\Models\Leave;
use App\Services\LeaveService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveController extends Controller
{
    public function __construct(
        protected LeaveService $leaveService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->leaveService->getDataTable($request));
        }

        $leaves = Leave::with(['employee', 'leaveType'])->paginate(15);

        return view('leaves.index', compact('leaves'));
    }

    public function create(): View
    {
        $data = $this->leaveService->getFormData();

        return view('leaves.create', $data);
    }

    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        $this->leaveService->create($request->validated());

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request created successfully.');
    }

    public function show(Leave $leave): View
    {
        $leave->load(['employee', 'leaveType', 'approvedBy', 'createdBy']);

        return view('leaves.show', compact('leave'));
    }

    public function edit(Leave $leave): View
    {
        $data = $this->leaveService->getFormData();
        $data['leave'] = $leave;

        return view('leaves.edit', $data);
    }

    public function update(Request $request, Leave $leave): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days_count' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->leaveService->update($leave, $validated);

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request updated successfully.');
    }

    public function destroy(Leave $leave): RedirectResponse
    {
        $this->leaveService->delete($leave);

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request deleted successfully.');
    }

    public function approve(int $id): RedirectResponse
    {
        $leave = Leave::findOrFail($id);
        $this->leaveService->approve($leave);

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request approved successfully.');
    }

    public function reject(int $id, UpdateLeaveStatusRequest $request): RedirectResponse
    {
        $leave = Leave::findOrFail($id);
        $this->leaveService->reject($leave, $request->validated());

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request rejected.');
    }
}
