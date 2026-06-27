@extends('layouts.app')

@section('title', $shift->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $shift->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shifts.index') }}">{{ __('Shifts') }}</a></li>
                    <li class="breadcrumb-item active">{{ $shift->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Shift Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Name') }}</th>
                        <td>{{ $shift->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <td>{{ $shift->code ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Start Time') }}</th>
                        <td>{{ $shift->start_time ? \Carbon\Carbon::parse($shift->start_time)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('End Time') }}</th>
                        <td>{{ $shift->end_time ? \Carbon\Carbon::parse($shift->end_time)->format('H:i') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Grace Minutes') }}</th>
                        <td>{{ $shift->grace_minutes ?? $shift->tolerance_minutes ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Description') }}</th>
                        <td>{{ $shift->description ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            <span class="badge bg-{{ $shift->is_active ? 'success' : 'secondary' }}">
                                {{ $shift->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('shifts.edit', $shift) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Shift') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $shift->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('shifts.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('shifts.destroy', $shift) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
