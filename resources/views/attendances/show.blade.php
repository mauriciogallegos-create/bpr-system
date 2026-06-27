@extends('layouts.app')

@section('title', __('Attendance Details'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Attendance Details') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendances.index') }}">{{ __('Attendance') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Details') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Attendance Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Employee') }}</th>
                        <td>{{ $attendance->employee?->full_name ?? $attendance->employee?->first_name . ' ' . $attendance->employee?->last_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <td>{{ $attendance->date ? \Carbon\Carbon::parse($attendance->date)->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Check In') }}</th>
                        <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Check Out') }}</th>
                        <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Expected Check In') }}</th>
                        <td>{{ $attendance->expected_check_in ? \Carbon\Carbon::parse($attendance->expected_check_in)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Expected Check Out') }}</th>
                        <td>{{ $attendance->expected_check_out ? \Carbon\Carbon::parse($attendance->expected_check_out)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusColors = [
                                    'present' => 'success',
                                    'late' => 'warning',
                                    'overtime' => 'info',
                                    'absent' => 'danger',
                                    'half_day' => 'secondary',
                                    'holiday' => 'primary',
                                    'permit' => 'dark',
                                ];
                                $badgeClass = $statusColors[$attendance->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $badgeClass }}">{{ __(ucfirst(str_replace('_', ' ', $attendance->status))) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Late Minutes') }}</th>
                        <td>{{ $attendance->late_minutes ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Overtime Minutes') }}</th>
                        <td>{{ $attendance->overtime_minutes ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Notes') }}</th>
                        <td>{{ $attendance->notes ?? __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Attendance') }}',
            '{{ __('Are you sure you want to delete this attendance record?') }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
