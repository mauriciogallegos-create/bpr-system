<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\Position;
use App\Models\SalaryHistory;
use App\Repositories\EmployeeRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EmployeeService extends BaseService
{
    protected EmployeeRepository $employeeRepository;

    public function __construct(EmployeeRepository $employeeRepository)
    {
        parent::__construct($employeeRepository);
        $this->employeeRepository = $employeeRepository;
    }

    public function registerEmployee(array $data): ?Model
    {
        return DB::transaction(function () use ($data) {
            $employee = $this->employeeRepository->create($data);

            EmploymentHistory::create([
                'employee_id' => $employee->id,
                'position_id' => $data['position_id'] ?? null,
                'department_id' => $data['department_id'] ?? null,
                'branch_id' => $data['branch_id'] ?? null,
                'action_type' => 'hire',
                'effective_date' => $data['hire_date'] ?? now(),
                'reason' => 'Employee registration',
                'created_by' => $data['created_by'] ?? null,
            ]);

            return $employee;
        });
    }

    public function updateSalary(int $id, float $salary, string $reason, ?int $approvedBy = null): ?Model
    {
        return DB::transaction(function () use ($id, $salary, $reason, $approvedBy) {
            $employee = $this->employeeRepository->findById($id);

            if (!$employee) {
                return null;
            }

            $previousSalary = $employee->salary;

            $employee = $this->employeeRepository->update($id, ['salary' => $salary]);

            SalaryHistory::create([
                'employee_id' => $id,
                'previous_salary' => $previousSalary,
                'new_salary' => $salary,
                'percentage_change' => $previousSalary > 0
                    ? round((($salary - $previousSalary) / $previousSalary) * 100, 2)
                    : 100,
                'change_type' => $salary > $previousSalary ? 'increase' : 'decrease',
                'reason' => $reason,
                'effective_date' => now(),
                'approved_by' => $approvedBy,
            ]);

            return $employee;
        });
    }

    public function updatePosition(int $id, int $positionId, string $reason, ?int $createdBy = null): ?Model
    {
        return DB::transaction(function () use ($id, $positionId, $reason, $createdBy) {
            $employee = $this->employeeRepository->findById($id);

            if (!$employee) {
                return null;
            }

            $previousData = [
                'position_id' => $employee->position_id,
                'department_id' => $employee->department_id,
                'branch_id' => $employee->branch_id,
            ];

            $employee = $this->employeeRepository->update($id, ['position_id' => $positionId]);

            $position = \App\Models\Position::with('department')->find($positionId);

            EmploymentHistory::create([
                'employee_id' => $id,
                'position_id' => $positionId,
                'department_id' => $position?->department_id,
                'branch_id' => $employee->branch_id,
                'action_type' => 'position_change',
                'effective_date' => now(),
                'previous_data' => $previousData,
                'new_data' => [
                    'position_id' => $positionId,
                    'department_id' => $position?->department_id,
                ],
                'reason' => $reason,
                'created_by' => $createdBy,
            ]);

            return $employee;
        });
    }

    public function terminateEmployee(int $id, string $reason, ?int $createdBy = null): ?Model
    {
        return DB::transaction(function () use ($id, $reason, $createdBy) {
            $employee = $this->employeeRepository->findById($id);

            if (!$employee) {
                return null;
            }

            $employee = $this->employeeRepository->update($id, ['status' => 'terminated']);

            EmploymentHistory::create([
                'employee_id' => $id,
                'position_id' => $employee->position_id,
                'department_id' => $employee->department_id,
                'branch_id' => $employee->branch_id,
                'action_type' => 'termination',
                'effective_date' => now(),
                'reason' => $reason,
                'created_by' => $createdBy,
            ]);

            return $employee;
        });
    }

    public function getFullHistory(int $id): array
    {
        $employee = $this->employeeRepository->getEmployeeWithRelations($id);

        if (!$employee) {
            return [];
        }

        return [
            'employee' => $employee,
            'salary_history' => $employee->salaryHistory,
            'employment_history' => $employee->employmentHistory,
            'evaluations' => $employee->evaluations,
        ];
    }

    public function searchEmployees(string $query): Collection
    {
        return $this->employeeRepository->search($query);
    }

    public function getDataTable($request): array
    {
        return $this->employeeRepository->paginate(15)->toArray();
    }

    public function getFormData(): array
    {
        return [
            'departments' => Department::all(),
            'positions' => Position::all(),
            'branches' => Branch::all(),
        ];
    }
}
