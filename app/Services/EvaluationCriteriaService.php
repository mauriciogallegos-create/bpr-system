<?php

namespace App\Services;

use App\Models\EvaluationCriterion;

class EvaluationCriteriaService
{
    public function all()
    {
        return EvaluationCriterion::all();
    }

    public function paginate(int $perPage = 15)
    {
        return EvaluationCriterion::paginate($perPage);
    }

    public function findById(int $id): ?EvaluationCriterion
    {
        return EvaluationCriterion::find($id);
    }

    public function create(array $data): EvaluationCriterion
    {
        return EvaluationCriterion::create($data);
    }

    public function update(int $id, array $data): ?EvaluationCriterion
    {
        $criteria = EvaluationCriterion::find($id);
        if ($criteria) {
            $criteria->update($data);
        }
        return $criteria;
    }

    public function delete(int $id): bool
    {
        return EvaluationCriterion::destroy($id) > 0;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
