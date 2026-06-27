@extends('layouts.app')

@section('title', __('Employment History Detail'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Employment History Detail') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employment-history.index') }}">{{ __('Employment History') }}</a></li>
                    <li class="breadcrumb-item active">#{{ $record->id }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Record Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Employee') }}</th>
                        <td>{{ $record->employee?->first_name }} {{ $record->employee?->last_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Action Type') }}</th>
                        <td>
                            @php
                                $actionMap = ['hire' => 'success', 'promotion' => 'info', 'transfer' => 'warning', 'termination' => 'danger', 'resignation' => 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $actionMap[$record->action_type] ?? 'secondary' }}">{{ __(ucfirst(str_replace('_', ' ', $record->action_type))) }}</span>
                        </td>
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
                        <th>{{ __('Recorded At') }}</th>
                        <td>{{ $record->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Previous Data') }}</div>
            <div class="card-body">
                @php $prev = $record->previous_data ?? $record->old_values ?? null; @endphp
                @if($prev)
                    <pre class="mb-0" style="max-height: 300px; overflow-y: auto;"><code>{{ is_string($prev) ? $prev : json_encode($prev, JSON_PRETTY_PRINT) }}</code></pre>
                @else
                    <p class="text-muted mb-0">{{ __('No previous data recorded.') }}</p>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">{{ __('New Data') }}</div>
            <div class="card-body">
                @php $new = $record->new_data ?? $record->new_values ?? null; @endphp
                @if($new)
                    <pre class="mb-0" style="max-height: 300px; overflow-y: auto;"><code>{{ is_string($new) ? $new : json_encode($new, JSON_PRETTY_PRINT) }}</code></pre>
                @else
                    <p class="text-muted mb-0">{{ __('No new data recorded.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('employment-history.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('Back') }}
    </a>
</div>
@endsection
