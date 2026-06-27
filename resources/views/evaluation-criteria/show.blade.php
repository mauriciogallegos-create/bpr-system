@extends('layouts.app')

@section('title', $criterion->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $criterion->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('evaluation-criteria.index') }}">{{ __('Evaluation Criteria') }}</a></li>
                    <li class="breadcrumb-item active">{{ $criterion->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Criterion Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Name') }}</th>
                        <td>{{ $criterion->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $criterion->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Max Score') }}</th>
                        <td>{{ $criterion->max_score }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Weight') }}</th>
                        <td>{{ $criterion->weight }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Active') }}</th>
                        <td>
                            <span class="badge bg-{{ $criterion->is_active ? 'success' : 'secondary' }}">
                                {{ $criterion->is_active ? __('Yes') : __('No') }}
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
                <p>{{ $criterion->description ?? __('No description provided.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('evaluation-criteria.edit', $criterion) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Criterion') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $criterion->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('evaluation-criteria.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('evaluation-criteria.destroy', $criterion) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
