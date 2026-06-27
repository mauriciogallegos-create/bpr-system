@extends('layouts.app')

@section('title', $document->title)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $document->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee-documents.index') }}">{{ __('Employee Documents') }}</a></li>
                    <li class="breadcrumb-item active">{{ $document->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Document Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Title') }}</th>
                        <td>{{ $document->title }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <td>{{ $document->employee?->first_name }} {{ $document->employee?->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Document Type') }}</th>
                        <td>{{ $document->documentType?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('File Name') }}</th>
                        <td>{{ $document->file_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('File Size') }}</th>
                        <td>{{ $document->file_size ? number_format($document->file_size / 1024, 1) . ' KB' : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Expiry Date') }}</th>
                        <td>{{ $document->expiry_date ? $document->expiry_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $isExpired = $document->expiry_date && $document->expiry_date->isPast();
                            @endphp
                            <span class="badge bg-{{ $isExpired ? 'danger' : 'success' }}">
                                {{ $isExpired ? __('Expired') : __('Active') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Notes') }}</div>
            <div class="card-body">
                <p>{{ $document->notes ?? __('No notes provided.') }}</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">{{ __('Actions') }}</div>
            <div class="card-body">
                @if($document->file_path)
                    <a href="{{ route('employee-documents.download', $document) }}" class="btn btn-bpr-primary">
                        <i class="bi bi-download"></i> {{ __('Download File') }}
                    </a>
                @else
                    <p class="text-muted mb-0">{{ __('No file available for download.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('employee-documents.edit', $document) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Document') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $document->title]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('employee-documents.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('employee-documents.destroy', $document) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
