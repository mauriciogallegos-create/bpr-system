<?php

namespace App\Services\Admin;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleService
{
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Role::with('permissions')->paginate($perPage);
    }

    public function findById(int $id): ?Role
    {
        return Role::with('permissions')->findOrFail($id);
    }

    public function create(array $data): Role
    {
        $role = Role::create(['name' => $data['name'], 'guard_name' => $data['guard_name'] ?? 'web']);
        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function update(Role $role, array $data): Role
    {
        $role->update(['name' => $data['name']]);
        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }

    public function getAllPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0] ?? 'other';
        });
    }

    public function delete(Role $role): ?bool
    {
        return $role->delete();
    }
}
