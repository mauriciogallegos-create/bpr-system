<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveType;
use App\Repositories\LeaveRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeaveService extends BaseService
{
    protected LeaveRepository $leaveRepository;

    public function __construct(LeaveRepository $leaveRepository)
    {
        parent::__construct($leaveRepository);
        $this->leaveRepository = $leaveRepository;
    }

    public function requestLeave(array $data): Model
    {
        return $this->leaveRepository->create($data);
    }

    public function approveLeave(int $id, int $approvedBy): ?Model
    {
        return DB::transaction(function () use ($id, $approvedBy) {
            $leave = $this->leaveRepository->findById($id);

            if (!$leave || $leave->status !== 'pending') {
                return null;
            }

            return $this->leaveRepository->update($id, [
                'status' => 'approved',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
            ]);
        });
    }

    public function rejectLeave(int $id, int $approvedBy, string $reason): ?Model
    {
        return DB::transaction(function () use ($id, $approvedBy, $reason) {
            $leave = $this->leaveRepository->findById($id);

            if (!$leave || $leave->status !== 'pending') {
                return null;
            }

            return $this->leaveRepository->update($id, [
                'status' => 'rejected',
                'approved_by' => $approvedBy,
                'approved_at' => now(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    public function cancelLeave(int $id): ?Model
    {
        return DB::transaction(function () use ($id) {
            $leave = $this->leaveRepository->findById($id);

            if (!$leave || !in_array($leave->status, ['pending', 'approved'])) {
                return null;
            }

            return $this->leaveRepository->update($id, ['status' => 'cancelled']);
        });
    }

    public function getFormData(): array
    {
        return [
            'employees' => Employee::where('status', 'active')->get(),
            'leaveTypes' => LeaveType::all(),
        ];
    }

    public function approve(Model $leave): ?Model
    {
        return DB::transaction(function () use ($leave) {
            if ($leave->status !== 'pending') {
                return null;
            }

            return $this->leaveRepository->update($leave->id, [
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });
    }

    public function reject(Model $leave, array $data): ?Model
    {
        return DB::transaction(function () use ($leave, $data) {
            if ($leave->status !== 'pending') {
                return null;
            }

            return $this->leaveRepository->update($leave->id, [
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejection_reason' => $data['reason'] ?? null,
            ]);
        });
    }
}
