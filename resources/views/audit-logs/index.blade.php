@extends('layouts.app')

@section('title', __('Audit Logs'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Audit Logs') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Audit Logs') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="auditLogsTable">
                <thead>
                    <tr>
                        <th>{{ __('Timestamp') }}</th>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('Model Type') }}</th>
                        <th>{{ __('Model ID') }}</th>
                        <th>{{ __('IP Address') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                        <td>{{ $log->user?->name ?? ($log->causer?->name ?? __('System')) }}</td>
                        <td>
                            @php
                                $actionMap = ['created' => 'success', 'updated' => 'info', 'deleted' => 'danger', 'restored' => 'warning'];
                            @endphp
                            <span class="badge bg-{{ $actionMap[$log->event ?? $log->action] ?? 'secondary' }}">
                                {{ __(ucfirst($log->event ?? $log->action)) }}
                            </span>
                        </td>
                        <td><code>{{ class_basename($log->auditable_type ?? $log->subject_type ?? __('N/A')) }}</code></td>
                        <td>{{ $log->auditable_id ?? $log->subject_id ?? __('N/A') }}</td>
                        <td><code>{{ $log->ip_address ?? $log->ip ?? __('N/A') }}</code></td>
                        <td>
                            <a href="{{ route('audit-logs.show', $log) }}" class="btn btn-sm btn-outline-info" title="{{ __('View Details') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">{{ __('No audit logs found.') }}</td>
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
        $('#auditLogsTable').DataTable({
            responsive: true,
            order: [[0, 'desc']],
            pageLength: 25
        });
    });
</script>
@endpush
