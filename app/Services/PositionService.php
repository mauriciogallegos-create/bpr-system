<?php

namespace App\Services;

use App\Models\Department;
use App\Repositories\PositionRepository;

class PositionService extends BaseService
{
    public function __construct(PositionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getDataTable($request): array
    {
        return $this->repository->paginate(15)->toArray();
    }

    public function getDepartments()
    {
        return Department::all();
    }

    public function getByDepartment(int $departmentId)
    {
        return $this->repository->findByField('department_id', $departmentId);
    }
}
