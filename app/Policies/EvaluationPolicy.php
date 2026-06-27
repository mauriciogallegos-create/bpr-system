<?php

namespace App\Policies;

use App\Models\User;

class EvaluationPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('evaluations.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('evaluations.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('evaluations.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('evaluations.delete');
    }
}
