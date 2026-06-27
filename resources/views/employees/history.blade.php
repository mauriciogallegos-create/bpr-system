@extends('layouts.app')
@section('title', $employee->first_name . ' ' . $employee->last_name . ' - ' . __('History'))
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
                    <li class="breadcrumb-item active">{{ __('History') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
    </div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2"></i>{{ __('Employment History') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>{{ __('Date') }}</th><th>{{ __('Action') }}</th><th>{{ __('Position') }}</th><th>{{ __('Department') }}</th><th>{{ __('Branch') }}</th><th>{{ __('Reason') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($employee->employmentHistory as $entry)
                    <tr>
                        <td>{{ $entry->effective_date ? \Carbon\Carbon::parse($entry->effective_date)->format('M d, Y') : __('N/A') }}</td>
                        <td><span class="badge bg-info">{{ __(ucfirst(str_replace('_', ' ', $entry->action_type))) }}</span></td>
                        <td>{{ $entry->position?->name ?? __('N/A') }}</td>
                        <td>{{ $entry->department?->name ?? __('N/A') }}</td>
                        <td>{{ $entry->branch?->name ?? __('N/A') }}</td>
                        <td>{{ $entry->reason ?? __('N/A') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No history records found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
