<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditLogService
{
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return AuditLog::with('user')->latest()->paginate($perPage);
    }

    public function findById(int $id): ?AuditLog
    {
        return AuditLog::with('user')->findOrFail($id);
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
