@extends('layouts.app')

@section('title', __('Employee Documents'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Employee Documents') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Employee Documents') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('employee-documents.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Document') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($documents->count() > 0)
        <div class="table-responsive">
            <table class="table" id="documentsTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Document Type') }}</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('File Name') }}</th>
                        <th>{{ __('File Size') }}</th>
                        <th>{{ __('Expiry Date') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                    <tr>
                        <td>{{ $document->employee?->first_name }} {{ $document->employee?->last_name }}</td>
                        <td>{{ $document->documentType?->name ?? __('N/A') }}</td>
                        <td>{{ $document->title }}</td>
                        <td>{{ $document->file_name ?? __('N/A') }}</td>
                        <td>{{ $document->file_size ? number_format($document->file_size / 1024, 1) . ' KB' : __('N/A') }}</td>
                        <td>{{ $document->expiry_date ? $document->expiry_date->format('M d, Y') : __('N/A') }}</td>
                        <td>
                            @php
                                $isExpired = $document->expiry_date && $document->expiry_date->isPast();
                            @endphp
                            <span class="badge bg-{{ $isExpired ? 'danger' : 'success' }}">
                                {{ $isExpired ? __('Expired') : __('Active') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('employee-documents.show', $document) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('employee-documents.edit', $document) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Document') }}',
                                        '{{ __('Are you sure you want to delete :name?', ['name' => $document->title]) }}',
                                        function() { document.getElementById('delete-form-{{ $document->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $document->id }}" action="{{ route('employee-documents.destroy', $document) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $documents->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
            <p class="mt-3 mb-3">{{ __('No documents found.') }}</p>
            <a href="{{ route('employee-documents.create') }}" class="btn btn-bpr-primary">
                <i class="bi bi-plus-lg"></i> {{ __('Upload First Document') }}
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        try {
            $('#documentsTable').DataTable({
                responsive: true,
                order: [[0, 'asc']],
                language: { emptyTable: '{{ __('No documents found.') }}' }
            });
        } catch (e) {
            console.warn('DataTable init skipped:', e.message);
        }
    });
</script>
@endpush
