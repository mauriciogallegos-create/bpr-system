<?php

namespace App\Services;

use App\Models\Employee;
use App\Repositories\AttendanceRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AttendanceService extends BaseService
{
    protected AttendanceRepository $attendanceRepository;

    public function __construct(AttendanceRepository $attendanceRepository)
    {
        parent::__construct($attendanceRepository);
        $this->attendanceRepository = $attendanceRepository;
    }

    public function getDataTable($request): array
    {
        return $this->attendanceRepository->paginate(15)->toArray();
    }

    public function getActiveEmployees()
    {
        return Employee::where('status', 'active')->get();
    }

    public function registerAttendance(int $employeeId, string $date, ?string $checkIn, ?string $checkOut, ?int $registeredBy = null): \Illuminate\Database\Eloquent\Model
    {
        $data = [
            'employee_id' => $employeeId,
            'date' => $date,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'registered_by' => $registeredBy,
        ];

        return $this->attendanceRepository->create($data);
    }

    public function register(array $data): \Illuminate\Database\Eloquent\Model
    {
        return $this->attendanceRepository->create($data);
    }

    public function getMonthlyReport(int $year, int $month): Collection
    {
        return $this->attendanceRepository->getMonthlyReport($year, $month);
    }

    public function getToday(): Collection
    {
        return $this->attendanceRepository->findByField('date', now()->toDateString());
    }

    public function getMonthly(int $year, int $month): Collection
    {
        return $this->getMonthlyReport($year, $month);
    }

    public function markAbsent(int $employeeId, string $date, string $reason, ?int $registeredBy = null): \Illuminate\Database\Eloquent\Model
    {
        $data = [
            'employee_id' => $employeeId,
            'date' => $date,
            'status' => 'absent',
            'notes' => $reason,
            'registered_by' => $registeredBy,
        ];

        return $this->attendanceRepository->create($data);
    }
}
