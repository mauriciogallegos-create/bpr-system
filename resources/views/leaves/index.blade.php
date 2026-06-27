@extends('layouts.app')

@section('title', __('Leaves'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Leaves') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Leaves') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('leaves.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Leave') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="leavesTable">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Leave Type') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                        <th>{{ __('Days') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td>{{ $leave->code }}</td>
                        <td>{{ $leave->employee?->first_name }} {{ $leave->employee?->last_name }}</td>
                        <td>{{ $leave->leaveType?->name ?? __('N/A') }}</td>
                        <td>{{ $leave->start_date ? $leave->start_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $leave->end_date ? $leave->end_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $leave->days }}</td>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary', 'taken' => 'info'];
                                $statusClass = $statusClasses[$leave->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($leave->status)) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('leaves.show', $leave) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($leave->status == 'pending')
                                    <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('{{ __('Approve this leave?') }}')"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="{{ route('leaves.reject', $leave) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('Reject this leave?') }}')"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                @endif
                                <a href="{{ route('leaves.edit', $leave) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Leave') }}',
                                        '{{ __('Are you sure you want to delete leave :code?', ['code' => $leave->code]) }}',
                                        function() { document.getElementById('delete-form-{{ $leave->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $leave->id }}" action="{{ route('leaves.destroy', $leave) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">{{ __('No leaves found.') }}</td>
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
        $('#leavesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
