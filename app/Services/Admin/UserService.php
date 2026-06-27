<?php

namespace App\Services\Admin;

use App\Models\User;

class UserService
{
    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return User::with('roles')->paginate($perPage);
    }

    public function findById(int $id): ?User
    {
        return User::with('roles')->findOrFail($id);
    }

    public function create(array $data): User
    {
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }
        return $user;
    }

    public function update(User $user, array $data): User
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }
        return $user;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }

    public function delete(User $user): ?bool
    {
        return $user->delete();
    }
}
