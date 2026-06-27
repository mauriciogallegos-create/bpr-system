<?php

namespace App\Policies;

use App\Models\User;

class EmployeePolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('employees.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('employees.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('employees.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('employees.delete');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('employees.restore');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('employees.forceDelete');
    }
}
