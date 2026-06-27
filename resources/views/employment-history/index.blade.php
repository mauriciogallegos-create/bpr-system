@extends('layouts.app')

@section('title', __('Employment History'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Employment History') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Employment History') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="employmentHistoryTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Action Type') }}</th>
                        <th>{{ __('Position') }}</th>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Effective Date') }}</th>
                        <th>{{ __('Reason') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td>{{ $record->employee?->first_name }} {{ $record->employee?->last_name ?? __('N/A') }}</td>
                        <td>
                            @php
                                $actionMap = ['hire' => 'success', 'promotion' => 'info', 'transfer' => 'warning', 'termination' => 'danger', 'resignation' => 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $actionMap[$record->action_type] ?? 'secondary' }}">
                                {{ __(ucfirst(str_replace('_', ' ', $record->action_type))) }}
                            </span>
                        </td>
                        <td>{{ $record->position?->name ?? ($record->position_name ?? __('N/A')) }}</td>
                        <td>{{ $record->department?->name ?? ($record->department_name ?? __('N/A')) }}</td>
                        <td>{{ $record->effective_date ? $record->effective_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $record->reason ?? __('N/A') }}</td>
                        <td>
                            <a href="{{ route('employment-history.show', $record) }}" class="btn btn-sm btn-outline-info" title="{{ __('View Details') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">{{ __('No employment history records found.') }}</td>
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
        $('#employmentHistoryTable').DataTable({
            responsive: true,
            order: [[4, 'desc']],
            pageLength: 25
        });
    });
</script>
@endpush
