<?php

namespace App\Repositories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;

class AttendanceRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Attendance::class;
    }

    public function getByDateRange(string $start, string $end): Collection
    {
        return $this->model
            ->with('employee')
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->get();
    }

    public function getByEmployeeAndMonth(int $employeeId, int $month, int $year): Collection
    {
        return $this->model
            ->where('employee_id', $employeeId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();
    }

    public function getMonthlyReport(int $year, int $month): Collection
    {
        return $this->model
            ->with('employee.position', 'employee.department')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();
    }

    public function getTodayAttendance(): Collection
    {
        return $this->model
            ->with('employee')
            ->whereDate('date', today())
            ->get();
    }

    public function getLateEmployees(): Collection
    {
        return $this->model
            ->with('employee')
            ->whereDate('date', today())
            ->where(function ($query) {
                $query->where('status', 'late')
                      ->orWhere('late_minutes', '>', 0);
            })
            ->get();
    }
}
