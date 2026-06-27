<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Services\DocumentTypeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentTypeController extends Controller
{
    public function __construct(
        protected DocumentTypeService $documentTypeService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json($this->documentTypeService->getDataTable($request));
        }

        $documentTypes = DocumentType::paginate(15);

        return view('document-types.index', compact('documentTypes'));
    }

    public function create(): View
    {
        return view('document-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:document_types,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_required' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $this->documentTypeService->create($validated);

        return redirect()->route('document-types.index')
            ->with('success', 'Document type created successfully.');
    }

    public function show(DocumentType $documentType): View
    {
        $documentType->load('employeeDocuments.employee');

        return view('document-types.show', compact('documentType'));
    }

    public function edit(DocumentType $documentType): View
    {
        return view('document-types.edit', compact('documentType'));
    }

    public function update(Request $request, DocumentType $documentType): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('document_types', 'code')->ignore($documentType->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_required' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $this->documentTypeService->update($documentType, $validated);

        return redirect()->route('document-types.index')
            ->with('success', 'Document type updated successfully.');
    }

    public function destroy(DocumentType $documentType): RedirectResponse
    {
        $this->documentTypeService->delete($documentType);

        return redirect()->route('document-types.index')
            ->with('success', 'Document type deleted successfully.');
    }
}
