<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePositionRequest;
use App\Models\Position;
use App\Services\PositionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function __construct(
        protected PositionService $positionService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->positionService->getDataTable($request));
        }

        $positions = Position::with('department')->paginate(15);

        return view('positions.index', compact('positions'));
    }

    public function create(): View
    {
        $departments = $this->positionService->getDepartments();

        return view('positions.create', compact('departments'));
    }

    public function store(StorePositionRequest $request): RedirectResponse
    {
        $this->positionService->create($request->validated());

        return redirect()->route('positions.index')
            ->with('success', 'Position created successfully.');
    }

    public function show(Position $position): View
    {
        $position->load('department', 'employees');

        return view('positions.show', compact('position'));
    }

    public function edit(Position $position): View
    {
        $departments = $this->positionService->getDepartments();

        return view('positions.edit', compact('position', 'departments'));
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $this->positionService->update($position, $request->validate([
            'code' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('positions', 'code')->ignore($position->id)],
            'name' => ['required', 'string', 'max:255'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'gte:salary_min'],
            'department_id' => ['required', 'exists:departments,id'],
        ]));

        return redirect()->route('positions.index')
            ->with('success', 'Position updated successfully.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        $this->positionService->delete($position);

        return redirect()->route('positions.index')
            ->with('success', 'Position deleted successfully.');
    }

    public function getByDepartment(int $departmentId): JsonResponse
    {
        $positions = $this->positionService->getByDepartment($departmentId);

        return response()->json($positions);
    }
}
