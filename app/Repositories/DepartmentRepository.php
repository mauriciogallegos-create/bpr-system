<?php

namespace App\Repositories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

class DepartmentRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Department::class;
    }

    public function getWithEmployeeCount(): Collection
    {
        return $this->model
            ->withCount('employees')
            ->with('manager')
            ->orderBy('name')
            ->get();
    }

    public function getDepartmentKPI(int $id): array
    {
        $department = $this->model->with('employees')->findOrFail($id);

        $totalEmployees = $department->employees->count();
        $activeEmployees = $department->employees->where('status', 'active')->count();

        return [
            'department' => $department,
            'total_employees' => $totalEmployees,
            'active_employees' => $activeEmployees,
            'inactive_employees' => $totalEmployees - $activeEmployees,
        ];
    }
}
