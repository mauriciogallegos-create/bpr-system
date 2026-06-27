@extends('layouts.app')

@section('title', __('Document Types'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Document Types') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Document Types') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('document-types.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Document Type') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="documentTypesTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Requires Expiry') }}</th>
                        <th>{{ __('Active') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documentTypes as $documentType)
                    <tr>
                        <td>{{ $documentType->name }}</td>
                        <td>{{ $documentType->code }}</td>
                        <td>
                            <span class="badge bg-{{ $documentType->requires_expiry ? 'warning' : 'secondary' }}">
                                {{ $documentType->requires_expiry ? __('Yes') : __('No') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $documentType->is_active ? 'success' : 'secondary' }}">
                                {{ $documentType->is_active ? __('Yes') : __('No') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('document-types.show', $documentType) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('document-types.edit', $documentType) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Document Type') }}',
                                        '{{ __('Are you sure you want to delete :name?', ['name' => $documentType->name]) }}',
                                        function() { document.getElementById('delete-form-{{ $documentType->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $documentType->id }}" action="{{ route('document-types.destroy', $documentType) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('No document types found.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#documentTypesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
