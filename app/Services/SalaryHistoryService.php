<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\SalaryHistory;

class SalaryHistoryService
{
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return SalaryHistory::with(['employee', 'approvedBy'])->paginate($perPage);
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }

    public function getActiveEmployees()
    {
        return Employee::where('status', 'active')->get();
    }

    public function create(array $data): SalaryHistory
    {
        $data['created_by'] = auth()->id();
        return SalaryHistory::create($data);
    }

    public function update(SalaryHistory $record, array $data): SalaryHistory
    {
        $record->update($data);
        return $record;
    }

    public function delete(SalaryHistory $record): bool
    {
        return $record->delete();
    }
}