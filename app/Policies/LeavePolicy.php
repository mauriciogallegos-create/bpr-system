<?php

namespace App\Policies;

use App\Models\User;

class LeavePolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('leaves.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('leaves.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('leaves.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('leaves.delete');
    }

    public function approve(User $user): bool
    {
        return $user->hasPermissionTo('leaves.approve');
    }
}
