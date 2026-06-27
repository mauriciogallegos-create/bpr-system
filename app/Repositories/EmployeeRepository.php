<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EmployeeRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Employee::class;
    }

    public function findByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->get();
    }

    public function findByDepartment(int $departmentId): Collection
    {
        return $this->model->where('department_id', $departmentId)->get();
    }

    public function findByBranch(int $branchId): Collection
    {
        return $this->model->where('branch_id', $branchId)->get();
    }

    public function search(string $query): Collection
    {
        return $this->model
            ->where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('code', 'like', "%{$query}%")
            ->orWhere('id_number', 'like', "%{$query}%")
            ->get();
    }

    public function getActiveEmployees(): Collection
    {
        return $this->model->where('status', 'active')->get();
    }

    public function getEmployeeWithRelations(int $id): ?Model
    {
        return $this->model
            ->with([
                'user',
                'position.department',
                'department',
                'branch',
                'attendances',
                'leaves',
                'vacations',
                'trainings',
                'evaluations',
                'employmentHistory',
                'salaryHistory',
                'documents',
                'emergencyContacts',
                'skills',
                'employeeSchedules.shift',
            ])
            ->find($id);
    }

    public function getEmployeeAttendance(int $id, int $month, int $year): Collection
    {
        return $this->model
            ->findOrFail($id)
            ->attendances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();
    }

    public function getEmployeeEvaluations(int $id): Collection
    {
        return $this->model
            ->findOrFail($id)
            ->evaluations()
            ->with('details.criterion', 'evaluator')
            ->orderBy('evaluation_date', 'desc')
            ->get();
    }

    public function getBirthdaysThisMonth(): Collection
    {
        $month = now()->month;

        return $this->model
            ->whereMonth('birth_date', $month)
            ->where('status', 'active')
            ->orderByRaw('DAY(birth_date)')
            ->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['position', 'department', 'branch'])->paginate($perPage);
    }
}
