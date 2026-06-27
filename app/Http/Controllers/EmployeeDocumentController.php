<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\EmployeeDocument;
use App\Services\EmployeeDocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeDocumentController extends Controller
{
    public function __construct(
        protected EmployeeDocumentService $employeeDocumentService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->employeeDocumentService->getDataTable($request));
        }

        $documents = EmployeeDocument::with(['employee', 'documentType'])->paginate(15);

        return view('employee-documents.index', compact('documents'));
    }

    public function create(): View
    {
        $data = $this->employeeDocumentService->getFormData();

        return view('employee-documents.create', $data);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $this->employeeDocumentService->create($request->validated(), $request->file('file'));

        return redirect()->route('employee-documents.index')
            ->with('success', 'Document uploaded successfully.');
    }

    public function show(EmployeeDocument $employeeDocument): View
    {
        $employeeDocument->load(['employee', 'documentType', 'verifiedBy']);

        return view('employee-documents.show', compact('employeeDocument'));
    }

    public function edit(EmployeeDocument $employeeDocument): View
    {
        $data = $this->employeeDocumentService->getFormData();
        $data['document'] = $employeeDocument;

        return view('employee-documents.edit', $data);
    }

    public function update(Request $request, EmployeeDocument $employeeDocument): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'document_type_id' => ['required', 'exists:document_types,id'],
            'file' => ['nullable', 'file', 'max:2048', 'mimes:pdf,jpg,png'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
        ]);

        $this->employeeDocumentService->update($employeeDocument, $validated, $request->file('file'));

        return redirect()->route('employee-documents.index')
            ->with('success', 'Document updated successfully.');
    }

    public function destroy(EmployeeDocument $employeeDocument): RedirectResponse
    {
        $this->employeeDocumentService->delete($employeeDocument);

        return redirect()->route('employee-documents.index')
            ->with('success', 'Document deleted successfully.');
    }
}
