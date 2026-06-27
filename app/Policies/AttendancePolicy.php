<?php

namespace App\Policies;

use App\Models\User;

class AttendancePolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionTo('attendance.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('attendance.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('attendance.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('attendance.delete');
    }
}
