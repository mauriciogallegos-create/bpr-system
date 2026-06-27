@extends('layouts.app')
@section('title', $employee->first_name . ' ' . $employee->last_name . ' - ' . __('Schedule'))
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
                    <li class="breadcrumb-item active">{{ __('Schedule') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
    </div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-calendar-week me-2"></i>{{ __('Work Schedule') }}</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>{{ __('Shift') }}</th><th>{{ __('Start Time') }}</th><th>{{ __('End Time') }}</th><th>{{ __('Effective From') }}</th><th>{{ __('Effective To') }}</th><th>{{ __('Active') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($employee->employeeSchedules as $schedule)
                    <tr>
                        <td>{{ $schedule->shift?->name ?? __('N/A') }}</td>
                        <td>{{ $schedule->shift?->start_time ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') : __('N/A') }}</td>
                        <td>{{ $schedule->shift?->end_time ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i') : __('N/A') }}</td>
                        <td>{{ $schedule->effective_from ? \Carbon\Carbon::parse($schedule->effective_from)->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $schedule->effective_to ? \Carbon\Carbon::parse($schedule->effective_to)->format('M d, Y') : __('Current') }}</td>
                        <td><span class="badge bg-{{ $schedule->is_active ? 'success' : 'secondary' }}">{{ $schedule->is_active ? __('Yes') : __('No') }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No schedules found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
