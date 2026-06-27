@extends('layouts.app')

@section('title', $documentType->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $documentType->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('document-types.index') }}">{{ __('Document Types') }}</a></li>
                    <li class="breadcrumb-item active">{{ $documentType->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Document Type Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Name') }}</th>
                        <td>{{ $documentType->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $documentType->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Requires Expiry') }}</th>
                        <td>
                            <span class="badge bg-{{ $documentType->requires_expiry ? 'warning' : 'secondary' }}">
                                {{ $documentType->requires_expiry ? __('Yes') : __('No') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Active') }}</th>
                        <td>
                            <span class="badge bg-{{ $documentType->is_active ? 'success' : 'secondary' }}">
                                {{ $documentType->is_active ? __('Yes') : __('No') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Description') }}</div>
            <div class="card-body">
                <p>{{ $documentType->description ?? __('No description provided.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('document-types.edit', $documentType) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Document Type') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $documentType->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('document-types.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('document-types.destroy', $documentType) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
