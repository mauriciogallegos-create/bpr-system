<?php

namespace App\Services;

use App\Models\LeaveType;

class LeaveTypeService
{
    public function all()
    {
        return LeaveType::all();
    }

    public function paginate(int $perPage = 15)
    {
        return LeaveType::paginate($perPage);
    }

    public function findById(int $id): ?LeaveType
    {
        return LeaveType::find($id);
    }

    public function create(array $data): LeaveType
    {
        return LeaveType::create($data);
    }

    public function update(int $id, array $data): ?LeaveType
    {
        $leaveType = LeaveType::find($id);
        if ($leaveType) {
            $leaveType->update($data);
        }
        return $leaveType;
    }

    public function delete(int $id): bool
    {
        return LeaveType::destroy($id) > 0;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
