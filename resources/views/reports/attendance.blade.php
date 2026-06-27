@extends('layouts.app')

@section('title', __('Attendance Report'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Attendance Report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Attendance') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.attendance') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="from" class="form-label">{{ __('From Date') }}</label>
                <input type="date" class="form-control" id="from" name="from" value="{{ request('from') }}">
            </div>
            <div class="col-md-4">
                <label for="to" class="form-label">{{ __('To Date') }}</label>
                <input type="date" class="form-control" id="to" name="to" value="{{ request('to') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-funnel"></i> {{ __('Filter') }}
                </button>
                <a href="{{ route('reports.attendance') }}" class="btn btn-secondary">{{ __('Clear') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="attendanceReportTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Time In') }}</th>
                        <th>{{ __('Time Out') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Remarks') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances ?? [] as $attendance)
                    <tr>
                        <td>{{ $attendance->employee?->first_name }} {{ $attendance->employee?->last_name ?? __('N/A') }}</td>
                        <td>{{ $attendance->date ? $attendance->date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $attendance->time_in ?? __('N/A') }}</td>
                        <td>{{ $attendance->time_out ?? __('N/A') }}</td>
                        <td>
                            @php
                                $statusMap = ['present' => 'success', 'late' => 'warning', 'absent' => 'danger', 'half-day' => 'info'];
                            @endphp
                            <span class="badge bg-{{ $statusMap[$attendance->status] ?? 'secondary' }}">{{ __(ucfirst(str_replace('_', ' ', $attendance->status))) }}</span>
                        </td>
                        <td>{{ $attendance->remarks ?? __('N/A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">{{ __('No attendance records found.') }}</td>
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
        $('#attendanceReportTable').DataTable({
            responsive: true,
            order: [[1, 'desc']],
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-success' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-danger' },
                { extend: 'print', className: 'btn btn-sm btn-outline-info' }
            ]
        });
    });
</script>
@endpush
