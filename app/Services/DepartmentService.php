<?php

namespace App\Services;

use App\Models\Department;
use App\Repositories\DepartmentRepository;

class DepartmentService extends BaseService
{
    public function __construct(DepartmentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getDataTable($request): array
    {
        return $this->repository->paginate(15)->toArray();
    }

    public function getByBranch(int $branchId)
    {
        return Department::where('branch_id', $branchId)->get();
    }
}
