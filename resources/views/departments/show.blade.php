@extends('layouts.app')

@section('title', $department->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $department->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">{{ __('Departments') }}</a></li>
                    <li class="breadcrumb-item active">{{ $department->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Department Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 120px;">{{ __('Name') }}</th>
                        <td>{{ $department->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $department->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <td>{{ $department->description ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $department->created_at ? $department->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Statistics') }}</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ __('Total Positions:') }}</strong> {{ $department->positions_count ?? 0 }}</p>
                <p class="mb-1"><strong>{{ __('Total Employees:') }}</strong> {{ $department->employees_count ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('departments.edit', $department) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __("Delete Department") }}',
            '{{ __("Are you sure you want to delete :name?", ["name" => $department->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('departments.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('departments.destroy', $department) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
