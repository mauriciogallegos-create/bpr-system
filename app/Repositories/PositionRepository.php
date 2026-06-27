<?php

namespace App\Repositories;

use App\Models\Position;
use Illuminate\Database\Eloquent\Collection;

class PositionRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Position::class;
    }

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->model
            ->where('department_id', $departmentId)
            ->withCount('employees')
            ->orderBy('name')
            ->get();
    }
}
