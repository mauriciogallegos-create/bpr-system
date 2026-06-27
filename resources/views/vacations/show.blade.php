@extends('layouts.app')

@section('title', __('Vacation :code', ['code' => $vacation->code]))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Vacation :code', ['code' => $vacation->code]) }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vacations.index') }}">{{ __('Vacations') }}</a></li>
                    <li class="breadcrumb-item active">{{ $vacation->code }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Vacation Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Code') }}</th>
                        <td>{{ $vacation->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <td>{{ $vacation->employee?->first_name }} {{ $vacation->employee?->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Start Date') }}</th>
                        <td>{{ $vacation->start_date ? $vacation->start_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('End Date') }}</th>
                        <td>{{ $vacation->end_date ? $vacation->end_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Days') }}</th>
                        <td>{{ $vacation->days }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary'];
                                $statusClass = $statusClasses[$vacation->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($vacation->status)) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Reason') }}</th>
                        <td>{{ $vacation->reason ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $vacation->created_at ? $vacation->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    @if($vacation->status == 'pending')
        <form action="{{ route('vacations.approve', $vacation) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('Approve this vacation?') }}')"><i class="bi bi-check-lg"></i> {{ __('Approve') }}</button>
        </form>
        <form action="{{ route('vacations.reject', $vacation) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('Reject this vacation?') }}')"><i class="bi bi-x-lg"></i> {{ __('Reject') }}</button>
        </form>
    @endif
    <a href="{{ route('vacations.edit', $vacation) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Vacation') }}',
            '{{ __('Are you sure you want to delete vacation :code?', ['code' => $vacation->code]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('vacations.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('vacations.destroy', $vacation) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
