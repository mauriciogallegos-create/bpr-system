@extends('layouts.app')

@section('title', __('Vacations'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Vacations') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Vacations') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('vacations.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Vacation') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="vacationsTable">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                        <th>{{ __('Days') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vacations as $vacation)
                    <tr>
                        <td>{{ $vacation->code }}</td>
                        <td>{{ $vacation->employee?->first_name }} {{ $vacation->employee?->last_name }}</td>
                        <td>{{ $vacation->start_date ? $vacation->start_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $vacation->end_date ? $vacation->end_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $vacation->days }}</td>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary'];
                                $statusClass = $statusClasses[$vacation->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($vacation->status)) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('vacations.show', $vacation) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($vacation->status == 'pending')
                                    <form action="{{ route('vacations.approve', $vacation) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('{{ __('Approve this vacation?') }}')"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="{{ route('vacations.reject', $vacation) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('Reject this vacation?') }}')"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                @endif
                                <a href="{{ route('vacations.edit', $vacation) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Vacation') }}',
                                        '{{ __('Are you sure you want to delete vacation :code?', ['code' => $vacation->code]) }}',
                                        function() { document.getElementById('delete-form-{{ $vacation->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $vacation->id }}" action="{{ route('vacations.destroy', $vacation) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">{{ __('No vacations found.') }}</td>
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
        $('#vacationsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
