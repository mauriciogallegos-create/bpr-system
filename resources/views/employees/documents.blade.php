@extends('layouts.app')
@section('title', $employee->first_name . ' ' . $employee->last_name . ' - ' . __('Documents'))
@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $employee->first_name }} {{ $employee->last_name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">{{ __('Employees') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->first_name }} {{ $employee->last_name }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Documents') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employee-documents.create') }}" class="btn btn-bpr-primary"><i class="bi bi-plus-lg"></i> {{ __('New Document') }}</a>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-file-earmark me-2"></i>{{ __('Documents') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>{{ __('Title') }}</th><th>{{ __('Type') }}</th><th>{{ __('File') }}</th><th>{{ __('Expiry') }}</th><th>{{ __('Status') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($employee->documents as $doc)
                    <tr>
                        <td>{{ $doc->title }}</td>
                        <td>{{ $doc->documentType?->name ?? __('N/A') }}</td>
                        <td>{{ $doc->file_name ?? __('N/A') }}</td>
                        <td>{{ $doc->expiry_date ? \Carbon\Carbon::parse($doc->expiry_date)->format('M d, Y') : __('N/A') }}</td>
                        <td>
                            @php $expired = $doc->expiry_date && \Carbon\Carbon::parse($doc->expiry_date)->isPast(); @endphp
                            <span class="badge bg-{{ $expired ? 'danger' : 'success' }}">{{ $expired ? __('Expired') : __('Active') }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">{{ __('No documents found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
