@extends('layouts.app')

@section('title', __('Audit Log Detail'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Audit Log Detail') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('audit-logs.index') }}">{{ __('Audit Logs') }}</a></li>
                    <li class="breadcrumb-item active">#{{ $log->id }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('General Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Log ID') }}</th>
                        <td>{{ $log->id }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Timestamp') }}</th>
                        <td>{{ $log->created_at->format('M d, Y h:i:s A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('User') }}</th>
                        <td>{{ $log->user?->name ?? ($log->causer?->name ?? __('System')) }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Action') }}</th>
                        <td><span class="badge bg-{{ $log->event == 'created' ? 'success' : ($log->event == 'updated' ? 'info' : ($log->event == 'deleted' ? 'danger' : 'secondary')) }}">{{ __(ucfirst($log->event ?? $log->action)) }}</span></td>
                    </tr>
                    <tr>
                        <th>{{ __('Model Type') }}</th>
                        <td><code>{{ $log->auditable_type ?? $log->subject_type ?? __('N/A') }}</code></td>
                    </tr>
                    <tr>
                        <th>{{ __('Model ID') }}</th>
                        <td>{{ $log->auditable_id ?? $log->subject_id ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('IP Address') }}</th>
                        <td><code>{{ $log->ip_address ?? $log->ip ?? __('N/A') }}</code></td>
                    </tr>
                    <tr>
                        <th>{{ __('User Agent') }}</th>
                        <td class="text-break"><small>{{ $log->user_agent ?? $log->userAgent ?? __('N/A') }}</small></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Old Values') }}</div>
            <div class="card-body">
                @php $old = $log->old_values ?? $log->oldValues ?? null; @endphp
                @if($old && count(json_decode($old, true) ?? []))
                    <pre class="mb-0" style="max-height: 400px; overflow-y: auto;"><code>{{ json_encode(json_decode($old), JSON_PRETTY_PRINT) }}</code></pre>
                @else
                    <p class="text-muted mb-0">{{ __('No old values recorded.') }}</p>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">{{ __('New Values') }}</div>
            <div class="card-body">
                @php $new = $log->new_values ?? $log->newValues ?? null; @endphp
                @if($new && count(json_decode($new, true) ?? []))
                    <pre class="mb-0" style="max-height: 400px; overflow-y: auto;"><code>{{ json_encode(json_decode($new), JSON_PRETTY_PRINT) }}</code></pre>
                @else
                    <p class="text-muted mb-0">{{ __('No new values recorded.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('Back') }}
    </a>
</div>
@endsection
