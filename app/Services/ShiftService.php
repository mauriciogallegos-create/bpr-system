<?php

namespace App\Services;

use App\Models\Shift;

class ShiftService
{
    public function all()
    {
        return Shift::all();
    }

    public function paginate(int $perPage = 15)
    {
        return Shift::paginate($perPage);
    }

    public function findById(int $id): ?Shift
    {
        return Shift::find($id);
    }

    public function create(array $data): Shift
    {
        return Shift::create($data);
    }

    public function update(int $id, array $data): ?Shift
    {
        $shift = Shift::find($id);
        if ($shift) {
            $shift->update($data);
        }
        return $shift;
    }

    public function delete(int $id): bool
    {
        return Shift::destroy($id) > 0;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
