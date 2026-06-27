@extends('layouts.app')

@section('title', __('Trainings'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Trainings') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Trainings') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('trainings.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Training') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="trainingsTable">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Provider') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Cost') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $training)
                    <tr>
                        <td>{{ $training->code }}</td>
                        <td>{{ $training->title }}</td>
                        <td>{{ __(ucfirst($training->type)) }}</td>
                        <td>{{ $training->provider ?? __('N/A') }}</td>
                        <td>{{ $training->start_date ? $training->start_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $training->end_date ? $training->end_date->format('M d, Y') : __('N/A') }}</td>
                        <td>
                            @php
                                $statusClasses = ['planned' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                $statusClass = $statusClasses[$training->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(str_replace('_', ' ', ucfirst($training->status))) }}</span>
                        </td>
                        <td>{{ $training->cost ? number_format($training->cost, 2) : __('N/A') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('trainings.show', $training) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('trainings.edit', $training) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Training') }}',
                                        '{{ __('Are you sure you want to delete :name?', ['name' => $training->title]) }}',
                                        function() { document.getElementById('delete-form-{{ $training->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $training->id }}" action="{{ route('trainings.destroy', $training) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">{{ __('No trainings found.') }}</td>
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
        $('#trainingsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
