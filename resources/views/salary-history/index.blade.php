@extends('layouts.app')

@section('title', __('Salary History'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Salary History') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Salary History') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="salaryHistoryTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Previous Salary') }}</th>
                        <th>{{ __('New Salary') }}</th>
                        <th>{{ __('Change') }}</th>
                        <th>{{ __('Change Type') }}</th>
                        <th>{{ __('Effective Date') }}</th>
                        <th>{{ __('Reason') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    @php
                        $prev = (float) ($record->previous_salary ?? $record->old_salary ?? 0);
                        $new = (float) ($record->new_salary ?? $record->salary ?? 0);
                        $changePct = $prev > 0 ? round((($new - $prev) / $prev) * 100, 2) : 0;
                        $changeType = $record->change_type ?? ($changePct > 0 ? 'increase' : ($changePct < 0 ? 'decrease' : 'adjustment'));
                        $changeClass = $changeType === 'increase' ? 'success' : ($changeType === 'decrease' ? 'danger' : 'info');
                    @endphp
                    <tr>
                        <td>{{ $record->employee?->first_name }} {{ $record->employee?->last_name ?? __('N/A') }}</td>
                        <td>{{ $prev > 0 ? number_format($prev, 2) : __('N/A') }}</td>
                        <td>{{ $new > 0 ? number_format($new, 2) : __('N/A') }}</td>
                        <td>
                            <span class="badge bg-{{ $changeClass }}">
                                {{ $changePct >= 0 ? '+' : '' }}{{ $changePct }}%
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $changeClass }}">{{ __(ucfirst($changeType)) }}</span>
                        </td>
                        <td>{{ $record->effective_date ? $record->effective_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $record->reason ?? __('N/A') }}</td>
                        <td>
                            <a href="{{ route('salary-history.show', $record) }}" class="btn btn-sm btn-outline-info" title="{{ __('View Details') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">{{ __('No salary history records found.') }}</td>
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
        $('#salaryHistoryTable').DataTable({
            responsive: true,
            order: [[5, 'desc']],
            pageLength: 25
        });
    });
</script>
@endpush
