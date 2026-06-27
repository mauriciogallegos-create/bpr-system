@extends('layouts.app')

@section('title', $training->title)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $training->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('trainings.index') }}">{{ __('Trainings') }}</a></li>
                    <li class="breadcrumb-item active">{{ $training->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Training Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Code') }}</th>
                        <td>{{ $training->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Title') }}</th>
                        <td>{{ $training->title }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Type') }}</th>
                        <td>{{ __(ucfirst($training->type)) }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Provider') }}</th>
                        <td>{{ $training->provider ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Location') }}</th>
                        <td>{{ $training->location ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Duration') }}</th>
                        <td>{{ $training->duration_hours ? $training->duration_hours . ' ' . __('hours') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Start Date') }}</th>
                        <td>{{ $training->start_date ? $training->start_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('End Date') }}</th>
                        <td>{{ $training->end_date ? $training->end_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Cost') }}</th>
                        <td>{{ $training->cost ? '$' . number_format($training->cost, 2) : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusClasses = ['planned' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                $statusClass = $statusClasses[$training->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ str_replace('_', ' ', ucfirst($training->status)) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Description') }}</div>
            <div class="card-body">
                <p>{{ $training->description ?? __('No description provided.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">{{ __('Enrolled Employees') }}</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Score') }}</th>
                        <th>{{ __('Feedback') }}</th>
                        <th>{{ __('Completed At') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($training->employees as $employee)
                    <tr>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td>
                            @php
                                $enrollStatusClasses = ['enrolled' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'dropped' => 'danger'];
                                $enrollClass = $enrollStatusClasses[$employee->pivot->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $enrollClass }}">{{ __(ucfirst(str_replace('_', ' ', $employee->pivot->status))) }}</span>
                        </td>
                        <td>{{ $employee->pivot->score ?? __('N/A') }}</td>
                        <td>{{ $employee->pivot->feedback ?? __('N/A') }}</td>
                        <td>{{ $employee->pivot->completed_at ? \Carbon\Carbon::parse($employee->pivot->completed_at)->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('No employees enrolled.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('trainings.edit', $training) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Training') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $training->title]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('trainings.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('trainings.destroy', $training) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
