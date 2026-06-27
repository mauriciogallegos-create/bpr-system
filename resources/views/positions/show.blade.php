@extends('layouts.app')

@section('title', $position->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $position->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('positions.index') }}">{{ __('Positions') }}</a></li>
                    <li class="breadcrumb-item active">{{ $position->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Position Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 120px;">{{ __('Name') }}</th>
                        <td>{{ $position->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Department') }}</th>
                        <td>{{ $position->department?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Min Salary') }}</th>
                        <td>{{ $position->salary_min ? number_format($position->salary_min, 2) : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Max Salary') }}</th>
                        <td>{{ $position->salary_max ? number_format($position->salary_max, 2) : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <td>{{ $position->description ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $position->created_at ? $position->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Statistics') }}</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ __('Total Employees:') }}</strong> {{ $position->employees_count ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('positions.edit', $position) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Position') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $position->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('positions.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('positions.destroy', $position) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
