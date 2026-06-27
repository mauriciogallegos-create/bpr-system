<?php

namespace App\Services;

use App\Models\EmployeeDocument;
use App\Models\Employee;
use App\Models\DocumentType;

class EmployeeDocumentService
{
    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }

    public function paginate(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return EmployeeDocument::with(['employee', 'documentType'])->paginate($perPage);
    }

    public function getFormData(): array
    {
        return [
            'employees' => Employee::where('status', 'active')->get(),
            'documentTypes' => DocumentType::where('is_active', true)->get(),
        ];
    }

    public function create(array $data): EmployeeDocument
    {
        return EmployeeDocument::create($data);
    }

    public function update(EmployeeDocument $document, array $data): EmployeeDocument
    {
        $document->update($data);
        return $document;
    }

    public function delete(EmployeeDocument $document): bool
    {
        return $document->delete();
    }
}
