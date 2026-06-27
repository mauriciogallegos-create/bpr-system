<?php

namespace App\Services;

use App\Models\Employee;
use App\Repositories\VacationRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class VacationService extends BaseService
{
    protected VacationRepository $vacationRepository;

    public function __construct(VacationRepository $vacationRepository)
    {
        parent::__construct($vacationRepository);
        $this->vacationRepository = $vacationRepository;
    }

    public function requestVacation(array $data): Model
    {
        return $this->vacationRepository->create($data);
    }

    public function approveVacation(int $id, int $approvedBy): ?Model
    {
        return DB::transaction(function () use ($id, $approvedBy) {
            $vacation = $this->vacationRepository->findById($id);

            if (!$vacation || $vacation->status !== 'pending') {
                return null;
            }

            $employee = $vacation->employee;

            $employee->decrement('vacation_days_available', $vacation->days_count);

            return $this->vacationRepository->update($id, [
                'status' => 'approved',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
            ]);
        });
    }

    public function rejectVacation(int $id, int $approvedBy, string $reason): ?Model
    {
        return DB::transaction(function () use ($id, $approvedBy, $reason) {
            $vacation = $this->vacationRepository->findById($id);

            if (!$vacation || $vacation->status !== 'pending') {
                return null;
            }

            return $this->vacationRepository->update($id, [
                'status' => 'rejected',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    public function cancelVacation(int $id): ?Model
    {
        return DB::transaction(function () use ($id) {
            $vacation = $this->vacationRepository->findById($id);

            if (!$vacation || !in_array($vacation->status, ['pending', 'approved'])) {
                return null;
            }

            if ($vacation->status === 'approved') {
                $vacation->employee->increment('vacation_days_available', $vacation->days_count);
            }

            return $this->vacationRepository->update($id, ['status' => 'cancelled']);
        });
    }

    public function getActiveEmployees()
    {
        return Employee::where('status', 'active')
            ->where('vacation_days_available', '>', 0)
            ->get();
    }

    public function approve(Model $vacation): ?Model
    {
        return DB::transaction(function () use ($vacation) {
            if ($vacation->status !== 'pending') {
                return null;
            }

            $vacation->employee->decrement('vacation_days_available', $vacation->days_count);

            return $this->vacationRepository->update($vacation->id, [
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });
    }

    public function reject(Model $vacation, array $data): ?Model
    {
        return DB::transaction(function () use ($vacation, $data) {
            if ($vacation->status !== 'pending') {
                return null;
            }

            return $this->vacationRepository->update($vacation->id, [
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejection_reason' => $data['reason'] ?? null,
            ]);
        });
    }
}
