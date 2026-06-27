<?php

namespace App\Repositories;

use App\Models\Vacation;
use Illuminate\Database\Eloquent\Collection;

class VacationRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Vacation::class;
    }

    public function getPendingVacations(): Collection
    {
        return $this->model
            ->with('employee')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByStatus(string $status): Collection
    {
        return $this->model
            ->with('employee')
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByEmployee(int $employeeId): Collection
    {
        return $this->model
            ->where('employee_id', $employeeId)
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function getByDateRange(string $start, string $end): Collection
    {
        return $this->model
            ->with('employee')
            ->whereBetween('start_date', [$start, $end])
            ->orWhereBetween('end_date', [$start, $end])
            ->orderBy('start_date')
            ->get();
    }
}
