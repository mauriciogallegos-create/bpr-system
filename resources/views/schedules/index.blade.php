@extends('layouts.app')

@section('title', __('Schedules'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Schedules') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Schedules') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('schedules.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Schedule') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="schedulesTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Shift') }}</th>
                        <th>{{ __('Effective From') }}</th>
                        <th>{{ __('Effective To') }}</th>
                        <th>{{ __('Active') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->employee?->full_name ?? $schedule->employee?->first_name . ' ' . $schedule->employee?->last_name ?? __('N/A') }}</td>
                        <td>{{ $schedule->shift?->name ?? __('N/A') }}</td>
                        <td>{{ $schedule->effective_from ? \Carbon\Carbon::parse($schedule->effective_from)->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $schedule->effective_to ? \Carbon\Carbon::parse($schedule->effective_to)->format('M d, Y') : __('N/A') }}</td>
                        <td>
                            <span class="badge bg-{{ $schedule->is_active ? 'success' : 'secondary' }}">
                                {{ $schedule->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('schedules.show', $schedule) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Schedule') }}',
                                        '{{ __('Are you sure you want to delete this schedule?') }}',
                                        function() { document.getElementById('delete-form-{{ $schedule->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $schedule->id }}" action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">{{ __('No schedules found.') }}</td>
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
        $('#schedulesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
