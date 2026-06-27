<?php

namespace App\Http\Controllers;

use App\Models\EvaluationCriterion;
use App\Services\EvaluationCriteriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationCriteriaController extends Controller
{
    public function __construct(
        protected EvaluationCriteriaService $evaluationCriteriaService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->evaluationCriteriaService->getDataTable($request));
        }

        $criteria = EvaluationCriterion::paginate(15);

        return view('evaluation-criteria.index', compact('criteria'));
    }

    public function create(): View
    {
        return view('evaluation-criteria.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:evaluation_criteria,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:100'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $this->evaluationCriteriaService->create($validated);

        return redirect()->route('evaluation-criteria.index')
            ->with('success', 'Evaluation criterion created successfully.');
    }

    public function show(EvaluationCriterion $evaluationCriterion): View
    {
        return view('evaluation-criteria.show', compact('evaluationCriterion'));
    }

    public function edit(EvaluationCriterion $evaluationCriterion): View
    {
        return view('evaluation-criteria.edit', compact('evaluationCriterion'));
    }

    public function update(Request $request, EvaluationCriterion $evaluationCriterion): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('evaluation_criteria', 'code')->ignore($evaluationCriterion->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'max_score' => ['required', 'numeric', 'min:1', 'max:100'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $this->evaluationCriteriaService->update($evaluationCriterion, $validated);

        return redirect()->route('evaluation-criteria.index')
            ->with('success', 'Evaluation criterion updated successfully.');
    }

    public function destroy(EvaluationCriterion $evaluationCriterion): RedirectResponse
    {
        $this->evaluationCriteriaService->delete($evaluationCriterion);

        return redirect()->route('evaluation-criteria.index')
            ->with('success', 'Evaluation criterion deleted successfully.');
    }
}
