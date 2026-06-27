<?php

namespace App\Policies;

use App\Models\User;

class DepartmentPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('departments.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('departments.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('departments.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('departments.delete');
    }
}
