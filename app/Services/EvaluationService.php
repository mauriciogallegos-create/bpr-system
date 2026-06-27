<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EvaluationCriterion;
use App\Models\EvaluationDetail;
use App\Repositories\EvaluationRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EvaluationService extends BaseService
{
    protected EvaluationRepository $evaluationRepository;

    public function __construct(EvaluationRepository $evaluationRepository)
    {
        parent::__construct($evaluationRepository);
        $this->evaluationRepository = $evaluationRepository;
    }

    public function createEvaluation(array $data, array $details = []): Model
    {
        return DB::transaction(function () use ($data, $details) {
            $evaluation = $this->evaluationRepository->create($data);

            foreach ($details as $detail) {
                EvaluationDetail::create([
                    'evaluation_id' => $evaluation->id,
                    'criterion_id' => $detail['criterion_id'],
                    'score' => $detail['score'],
                    'comment' => $detail['comment'] ?? null,
                ]);
            }

            return $evaluation->load('details.criterion');
        });
    }

    public function submitEvaluation(int $id): ?Model
    {
        $evaluation = $this->evaluationRepository->findById($id);

        if (!$evaluation) {
            return null;
        }

        $overallScore = $this->calculateOverallScore($id);

        return $this->evaluationRepository->update($id, [
            'status' => 'completed',
            'overall_score' => $overallScore,
        ]);
    }

    public function calculateOverallScore(int $id): ?float
    {
        $details = EvaluationDetail::where('evaluation_id', $id)->get();

        if ($details->isEmpty()) {
            return null;
        }

        return round($details->avg('score'), 2);
    }

    public function getDepartmentAverages(int $departmentId, int $year): array
    {
        return $this->evaluationRepository->getAverageByDepartment($departmentId, $year);
    }

    public function getFormData(): array
    {
        return [
            'employees' => Employee::where('status', 'active')->get(),
            'criteria' => EvaluationCriterion::all(),
        ];
    }
}
