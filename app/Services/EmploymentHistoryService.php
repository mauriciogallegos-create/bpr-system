<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmploymentHistory;
use App\Models\Department;
use App\Models\Position;
use App\Models\Branch;

class EmploymentHistoryService
{
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return EmploymentHistory::with(['employee', 'position', 'department'])->paginate($perPage);
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }

    public function getFormData(): array
    {
        return [
            'employees' => Employee::where('status', 'active')->get(),
            'departments' => Department::all(),
            'positions' => Position::all(),
            'branches' => Branch::all(),
        ];
    }

    public function create(array $data): EmploymentHistory
    {
        $data['created_by'] = auth()->id();
        return EmploymentHistory::create($data);
    }

    public function update(EmploymentHistory $record, array $data): EmploymentHistory
    {
        $record->update($data);
        return $record;
    }

    public function delete(EmploymentHistory $record): bool
    {
        return $record->delete();
    }
}