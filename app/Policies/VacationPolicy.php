<?php

namespace App\Policies;

use App\Models\User;

class VacationPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('vacations.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('vacations.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('vacations.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('vacations.delete');
    }

    public function approve(User $user): bool
    {
        return $user->hasPermissionTo('vacations.approve');
    }
}
