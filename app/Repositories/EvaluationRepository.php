<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Collection;

class EvaluationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Evaluation::class;
    }

    public function getByEmployee(int $employeeId): Collection
    {
        return $this->model
            ->with('evaluator', 'details.criterion')
            ->where('employee_id', $employeeId)
            ->orderBy('evaluation_date', 'desc')
            ->get();
    }

    public function getByPeriod(string $period): Collection
    {
        return $this->model
            ->with('employee', 'evaluator')
            ->where('period', $period)
            ->orderBy('evaluation_date', 'desc')
            ->get();
    }

    public function getAverageByDepartment(int $departmentId, int $year): array
    {
        $employees = Employee::where('department_id', $departmentId)->pluck('id');

        $evaluations = $this->model
            ->whereIn('employee_id', $employees)
            ->whereYear('evaluation_date', $year)
            ->get();

        $average = $evaluations->avg('overall_score');
        $total = $evaluations->count();
        $rated = $evaluations->whereNotNull('overall_score')->count();

        return [
            'average_score' => round($average ?: 0, 2),
            'total_evaluations' => $total,
            'rated_evaluations' => $rated,
            'year' => $year,
            'department_id' => $departmentId,
        ];
    }

    public function getTopEmployees(int $limit = 10, ?int $year = null): Collection
    {
        $query = $this->model
            ->selectRaw('employee_id, AVG(overall_score) as avg_score')
            ->whereNotNull('overall_score')
            ->groupBy('employee_id')
            ->orderByDesc('avg_score')
            ->limit($limit);

        if ($year) {
            $query->whereYear('evaluation_date', $year);
        }

        $results = $query->get();

        $employeeIds = $results->pluck('employee_id');

        $employees = Employee::whereIn('id', $employeeIds)
            ->with('position', 'department')
            ->get()
            ->keyBy('id');

        return $results->map(function ($item) use ($employees) {
            $item->employee = $employees->get($item->employee_id);

            return $item;
        });
    }
}
