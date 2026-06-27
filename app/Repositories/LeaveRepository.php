<?php

namespace App\Repositories;

use App\Models\Leave;
use Illuminate\Database\Eloquent\Collection;

class LeaveRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Leave::class;
    }

    public function getPendingLeaves(): Collection
    {
        return $this->model
            ->with('employee', 'leaveType')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByStatus(string $status): Collection
    {
        return $this->model
            ->with('employee', 'leaveType')
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByEmployee(int $employeeId): Collection
    {
        return $this->model
            ->with('leaveType')
            ->where('employee_id', $employeeId)
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function getByDateRange(string $start, string $end): Collection
    {
        return $this->model
            ->with('employee', 'leaveType')
            ->whereBetween('start_date', [$start, $end])
            ->orWhereBetween('end_date', [$start, $end])
            ->orderBy('start_date')
            ->get();
    }
}
