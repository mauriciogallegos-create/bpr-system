<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrainingRequest;
use App\Models\Training;
use App\Services\TrainingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function __construct(
        protected TrainingService $trainingService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->trainingService->getDataTable($request));
        }

        $trainings = Training::paginate(15);

        return view('trainings.index', compact('trainings'));
    }

    public function create(): View
    {
        return view('trainings.create');
    }

    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        $this->trainingService->create($request->validated());

        return redirect()->route('trainings.index')
            ->with('success', 'Training created successfully.');
    }

    public function show(Training $training): View
    {
        $training->load(['employees', 'createdBy']);

        return view('trainings.show', compact('training'));
    }

    public function edit(Training $training): View
    {
        return view('trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('trainings', 'code')->ignore($training->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'duration_hours' => ['nullable', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:100'],
            'provider' => ['nullable', 'string', 'max:255'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:planned,in_progress,completed,cancelled'],
        ]);

        $this->trainingService->update($training, $validated);

        return redirect()->route('trainings.index')
            ->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        $this->trainingService->delete($training);

        return redirect()->route('trainings.index')
            ->with('success', 'Training deleted successfully.');
    }

    public function enroll(int $id, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ]);

        $training = Training::findOrFail($id);
        $this->trainingService->enroll($training, $validated['employee_id']);

        return redirect()->route('trainings.show', $training)
            ->with('success', 'Employee enrolled successfully.');
    }

    public function complete(int $id, int $employeeId, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $training = Training::findOrFail($id);
        $this->trainingService->complete($training, $employeeId, $validated);

        return redirect()->route('trainings.show', $training)
            ->with('success', 'Training marked as completed.');
    }
}
