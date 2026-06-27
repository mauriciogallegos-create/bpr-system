@extends('layouts.app')

@section('title', $leaveType->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $leaveType->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('leave-types.index') }}">{{ __('Leave Types') }}</a></li>
                    <li class="breadcrumb-item active">{{ $leaveType->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Leave Type Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 160px;">{{ __('Name') }}</th>
                        <td>{{ $leaveType->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $leaveType->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <td>{{ $leaveType->description ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Max Days/Year') }}</th>
                        <td>{{ $leaveType->max_days_per_year }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Requires Approval') }}</th>
                        <td>
                            @if($leaveType->requires_approval)
                                <span class="badge bg-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Paid') }}</th>
                        <td>
                            @if($leaveType->is_paid)
                                <span class="badge bg-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Color') }}</th>
                        <td>
                            <span class="badge" style="background-color: {{ $leaveType->color }}; color: #fff;">
                                <i class="bi bi-circle-fill me-1"></i> {{ $leaveType->color }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @if($leaveType->is_active)
                                <span class="badge bg-success">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $leaveType->created_at ? $leaveType->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('leave-types.edit', $leaveType) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Leave Type') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $leaveType->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('leave-types.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('leave-types.destroy', $leaveType) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
