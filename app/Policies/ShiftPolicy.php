<?php

namespace App\Policies;

use App\Models\User;

class ShiftPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('shifts.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('shifts.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('shifts.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('shifts.delete');
    }
}
