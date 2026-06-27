@extends('layouts.app')

@section('title', __('Leave :code', ['code' => $leave->code]))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Leave :code', ['code' => $leave->code]) }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('leaves.index') }}">{{ __('Leaves') }}</a></li>
                    <li class="breadcrumb-item active">{{ $leave->code }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Leave Details') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Code') }}</th>
                        <td>{{ $leave->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <td>{{ $leave->employee?->first_name }} {{ $leave->employee?->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Leave Type') }}</th>
                        <td>{{ $leave->leaveType?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Start Date') }}</th>
                        <td>{{ $leave->start_date ? $leave->start_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('End Date') }}</th>
                        <td>{{ $leave->end_date ? $leave->end_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Days') }}</th>
                        <td>{{ $leave->days }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary', 'taken' => 'info'];
                                $statusClass = $statusClasses[$leave->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($leave->status)) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Reason') }}</th>
                        <td>{{ $leave->reason ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $leave->created_at ? $leave->created_at->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    @if($leave->status == 'pending')
        <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('Approve this leave?') }}')"><i class="bi bi-check-lg"></i> {{ __('Approve') }}</button>
        </form>
        <form action="{{ route('leaves.reject', $leave) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('Reject this leave?') }}')"><i class="bi bi-x-lg"></i> {{ __('Reject') }}</button>
        </form>
    @endif
    <a href="{{ route('leaves.edit', $leave) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Leave') }}',
            '{{ __('Are you sure you want to delete leave :code?', ['code' => $leave->code]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('leaves.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('leaves.destroy', $leave) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
