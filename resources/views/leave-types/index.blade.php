@extends('layouts.app')

@section('title', __('Leave Types'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Leave Types') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Leave Types') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('leave-types.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Leave Type') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="leaveTypesTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Max Days/Year') }}</th>
                        <th>{{ __('Requires Approval') }}</th>
                        <th>{{ __('Paid') }}</th>
                        <th>{{ __('Color') }}</th>
                        <th>{{ __('Active') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveTypes as $leaveType)
                    <tr>
                        <td>{{ $leaveType->name }}</td>
                        <td>{{ $leaveType->code }}</td>
                        <td>{{ $leaveType->max_days_per_year }}</td>
                        <td>
                            @if($leaveType->requires_approval)
                                <span class="badge bg-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($leaveType->is_paid)
                                <span class="badge bg-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background-color: {{ $leaveType->color }}; color: #fff;">
                                <i class="bi bi-circle-fill me-1"></i> {{ $leaveType->color }}
                            </span>
                        </td>
                        <td>
                            @if($leaveType->is_active)
                                <span class="badge bg-success">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('leave-types.show', $leaveType) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('leave-types.edit', $leaveType) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Leave Type') }}',
                                        '{{ __('Are you sure you want to delete :name?', ['name' => $leaveType->name]) }}',
                                        function() { document.getElementById('delete-form-{{ $leaveType->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $leaveType->id }}" action="{{ route('leave-types.destroy', $leaveType) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">{{ __('No leave types found.') }}</td>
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
        $('#leaveTypesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
