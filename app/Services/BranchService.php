<?php

namespace App\Services;

use App\Models\Branch;

class BranchService
{
    public function all()
    {
        return Branch::all();
    }

    public function paginate(int $perPage = 15)
    {
        return Branch::paginate($perPage);
    }

    public function findById(int $id): ?Branch
    {
        return Branch::find($id);
    }

    public function create(array $data): Branch
    {
        return Branch::create($data);
    }

    public function update(int $id, array $data): ?Branch
    {
        $branch = Branch::find($id);
        if ($branch) {
            $branch->update($data);
        }
        return $branch;
    }

    public function delete(int $id): bool
    {
        return Branch::destroy($id) > 0;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
