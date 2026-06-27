@extends('layouts.app')

@section('title', __('Salary Change Detail'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Salary Change Detail') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('salary-history.index') }}">{{ __('Salary History') }}</a></li>
                    <li class="breadcrumb-item active">#{{ $record->id }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Salary Change Information') }}</div>
            <div class="card-body">
                @php
                    $prev = (float) ($record->previous_salary ?? $record->old_salary ?? 0);
                    $new = (float) ($record->new_salary ?? $record->salary ?? 0);
                    $changePct = $prev > 0 ? round((($new - $prev) / $prev) * 100, 2) : 0;
                    $changeType = $record->change_type ?? ($changePct > 0 ? 'increase' : ($changePct < 0 ? 'decrease' : 'adjustment'));
                    $changeClass = $changeType === 'increase' ? 'success' : ($changeType === 'decrease' ? 'danger' : 'info');
                @endphp
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Employee') }}</th>
                        <td>{{ $record->employee?->first_name }} {{ $record->employee?->last_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Previous Salary') }}</th>
                        <td>{{ $prev > 0 ? number_format($prev, 2) : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('New Salary') }}</th>
                        <td>{{ $new > 0 ? number_format($new, 2) : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Difference') }}</th>
                        <td class="text-{{ $changeClass }} fw-bold">
                            {{ $prev > 0 ? number_format($new - $prev, 2) : __('N/A') }}
                            <span class="badge bg-{{ $changeClass }} ms-2">{{ $changePct >= 0 ? '+' : '' }}{{ $changePct }}%</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Change Type') }}</th>
                        <td><span class="badge bg-{{ $changeClass }}">{{ __(ucfirst($changeType)) }}</span></td>
                    </tr>
                    <tr>
                        <th>{{ __('Effective Date') }}</th>
                        <td>{{ $record->effective_date ? $record->effective_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Reason') }}</th>
                        <td>{{ $record->reason ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Approved By') }}</th>
                        <td>{{ $record->approvedBy?->name ?? ($record->approved_by ?? __('N/A')) }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Recorded At') }}</th>
                        <td>{{ $record->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        @if($record->notes)
        <div class="card mb-3">
            <div class="card-header">{{ __('Notes') }}</div>
            <div class="card-body">
                <p class="mb-0">{{ $record->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('salary-history.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('Back') }}
    </a>
</div>
@endsection
