<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEvaluationRequest;
use App\Models\Evaluation;
use App\Services\EvaluationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(
        protected EvaluationService $evaluationService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->evaluationService->getDataTable($request));
        }

        $evaluations = Evaluation::with(['employee', 'evaluator'])->paginate(15);

        return view('evaluations.index', compact('evaluations'));
    }

    public function create(): View
    {
        $data = $this->evaluationService->getFormData();

        return view('evaluations.create', $data);
    }

    public function store(StoreEvaluationRequest $request): RedirectResponse
    {
        $this->evaluationService->create($request->validated());

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation created successfully.');
    }

    public function show(Evaluation $evaluation): View
    {
        $evaluation->load(['employee', 'evaluator', 'details.criterion']);

        return view('evaluations.show', compact('evaluation'));
    }

    public function edit(Evaluation $evaluation): View
    {
        $data = $this->evaluationService->getFormData();
        $data['evaluation'] = $evaluation;

        return view('evaluations.edit', $data);
    }

    public function update(Request $request, Evaluation $evaluation): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'evaluation_date' => ['required', 'date'],
            'period' => ['required', 'string', 'max:100'],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.criteria_id' => ['required', 'exists:evaluation_criteria,id'],
            'criteria.*.score' => ['required', 'numeric', 'min:0'],
            'criteria.*.comments' => ['nullable', 'string', 'max:500'],
        ]);

        $this->evaluationService->update($evaluation, $validated);

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation updated successfully.');
    }

    public function destroy(Evaluation $evaluation): RedirectResponse
    {
        $this->evaluationService->delete($evaluation);

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation deleted successfully.');
    }
}
