<?php

namespace App\Policies;

use App\Models\User;

class PositionPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('positions.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('positions.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('positions.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('positions.delete');
    }
}
