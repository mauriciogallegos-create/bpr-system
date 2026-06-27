@extends('layouts.app')

@section('title', __('Attendance'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Attendance') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Attendance') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('attendances.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Attendance') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="attendancesTable">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Check In') }}</th>
                        <th>{{ __('Check Out') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Late Mins') }}</th>
                        <th>{{ __('Overtime Mins') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->date ? \Carbon\Carbon::parse($attendance->date)->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $attendance->employee?->full_name ?? $attendance->employee?->first_name . ' ' . $attendance->employee?->last_name ?? __('N/A') }}</td>
                        <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : __('N/A') }}</td>
                        <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : __('N/A') }}</td>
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
                        <td>{{ $attendance->late_minutes ?? 0 }}</td>
                        <td>{{ $attendance->overtime_minutes ?? 0 }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('attendances.show', $attendance) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Attendance') }}',
                                        '{{ __('Are you sure you want to delete this attendance record?') }}',
                                        function() { document.getElementById('delete-form-{{ $attendance->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $attendance->id }}" action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">{{ __('No attendance records found.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#attendancesTable').DataTable({
            responsive: true,
            order: [[0, 'desc']]
        });
    });
</script>
@endpush
