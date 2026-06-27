<?php

namespace App\Services;

use App\Models\TrainingEmployee;
use App\Repositories\TrainingRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TrainingService extends BaseService
{
    protected TrainingRepository $trainingRepository;

    public function __construct(TrainingRepository $trainingRepository)
    {
        parent::__construct($trainingRepository);
        $this->trainingRepository = $trainingRepository;
    }

    public function createTraining(array $data): Model
    {
        return $this->trainingRepository->create($data);
    }

    public function enrollEmployees(int $trainingId, array $employeeIds): void
    {
        $training = $this->trainingRepository->findById($trainingId);

        if (!$training) {
            return;
        }

        foreach ($employeeIds as $employeeId) {
            TrainingEmployee::firstOrCreate([
                'training_id' => $trainingId,
                'employee_id' => $employeeId,
            ], [
                'status' => 'enrolled',
            ]);
        }
    }

    public function completeTraining(int $trainingId, int $employeeId, ?float $score = null, ?string $feedback = null): ?TrainingEmployee
    {
        $pivot = TrainingEmployee::where('training_id', $trainingId)
            ->where('employee_id', $employeeId)
            ->first();

        if (!$pivot) {
            return null;
        }

        $pivot->update([
            'status' => 'completed',
            'score' => $score,
            'feedback' => $feedback,
            'completed_at' => now(),
        ]);

        return $pivot->fresh();
    }

    public function getCompletionRate(int $trainingId): array
    {
        $training = $this->trainingRepository->findById($trainingId);

        if (!$training) {
            return [
                'total_enrolled' => 0,
                'completed' => 0,
                'completion_rate' => 0,
            ];
        }

        $totalEnrolled = TrainingEmployee::where('training_id', $trainingId)->count();
        $completed = TrainingEmployee::where('training_id', $trainingId)
            ->where('status', 'completed')
            ->count();

        return [
            'total_enrolled' => $totalEnrolled,
            'completed' => $completed,
            'completion_rate' => $totalEnrolled > 0
                ? round(($completed / $totalEnrolled) * 100, 2)
                : 0,
        ];
    }

    public function getDataTable($request): array
    {
        return $this->trainingRepository->paginate(15)->toArray();
    }

    public function enroll(Model $training, int $employeeId): void
    {
        $this->enrollEmployees($training->id, [$employeeId]);
    }

    public function complete(Model $training, int $employeeId, array $data): ?TrainingEmployee
    {
        return $this->completeTraining(
            $training->id,
            $employeeId,
            $data['score'] ?? null,
            $data['feedback'] ?? null
        );
    }
}
