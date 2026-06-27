@extends('layouts.app')

@section('title', __('Schedule Details'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Schedule Details') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('schedules.index') }}">{{ __('Schedules') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Details') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Schedule Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Employee') }}</th>
                        <td>{{ $schedule->employee?->full_name ?? $schedule->employee?->first_name . ' ' . $schedule->employee?->last_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Shift') }}</th>
                        <td>{{ $schedule->shift?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Effective From') }}</th>
                        <td>{{ $schedule->effective_from ? \Carbon\Carbon::parse($schedule->effective_from)->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Effective To') }}</th>
                        <td>{{ $schedule->effective_to ? \Carbon\Carbon::parse($schedule->effective_to)->format('M d, Y') : __('Open-ended') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            <span class="badge bg-{{ $schedule->is_active ? 'success' : 'secondary' }}">
                                {{ $schedule->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Schedule') }}',
            '{{ __('Are you sure you want to delete this schedule?') }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
