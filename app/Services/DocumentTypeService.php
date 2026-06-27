<?php

namespace App\Services;

use App\Models\DocumentType;

class DocumentTypeService
{
    public function all()
    {
        return DocumentType::all();
    }

    public function paginate(int $perPage = 15)
    {
        return DocumentType::paginate($perPage);
    }

    public function findById(int $id): ?DocumentType
    {
        return DocumentType::find($id);
    }

    public function create(array $data): DocumentType
    {
        return DocumentType::create($data);
    }

    public function update(int $id, array $data): ?DocumentType
    {
        $dt = DocumentType::find($id);
        if ($dt) {
            $dt->update($data);
        }
        return $dt;
    }

    public function delete(int $id): bool
    {
        return DocumentType::destroy($id) > 0;
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
