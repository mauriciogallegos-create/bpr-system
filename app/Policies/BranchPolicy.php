<?php

namespace App\Policies;

use App\Models\User;

class BranchPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('branches.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('branches.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('branches.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('branches.delete');
    }
}
