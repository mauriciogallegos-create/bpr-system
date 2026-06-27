<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('users.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('users.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('users.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('users.delete');
    }
}
