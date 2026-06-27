<?php

namespace App\Policies;

use App\Models\User;

class TrainingPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('trainings.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('trainings.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('trainings.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('trainings.delete');
    }

    public function enroll(User $user): bool
    {
        return $user->hasPermissionTo('trainings.enroll');
    }
}
