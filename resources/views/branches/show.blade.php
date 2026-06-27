@extends('layouts.app')

@section('title', $branch->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $branch->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">{{ __('Branches') }}</a></li>
                    <li class="breadcrumb-item active">{{ $branch->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">{{ __('Branch Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 120px;">{{ __('Name') }}</th>
                        <td>{{ $branch->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $branch->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusClasses = ['active' => 'success', 'inactive' => 'secondary'];
                                $statusClass = $statusClasses[$branch->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($branch->status)) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Address') }}</th>
                        <td>{{ $branch->address ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('City') }}</th>
                        <td>{{ $branch->city ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Country') }}</th>
                        <td>{{ $branch->country ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Phone') }}</th>
                        <td>{{ $branch->phone ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Email') }}</th>
                        <td>{{ $branch->email ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $branch->created_at ? $branch->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">{{ __('Statistics') }}</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ __('Total Employees:') }}</strong> {{ $branch->employees_count ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('branches.edit', $branch) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __("Delete Branch") }}',
            '{{ __("Are you sure you want to delete :name?", ["name" => $branch->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('branches.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
