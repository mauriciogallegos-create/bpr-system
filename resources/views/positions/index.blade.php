@extends('layouts.app')

@section('title', __('Positions'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Positions') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Positions') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('positions.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Position') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="positionsTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Min Salary') }}</th>
                        <th>{{ __('Max Salary') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions as $position)
                    <tr>
                        <td>{{ $position->name }}</td>
                        <td>{{ $position->department?->name ?? __('N/A') }}</td>
                        <td>{{ $position->salary_min ? number_format($position->salary_min, 2) : __('N/A') }}</td>
                        <td>{{ $position->salary_max ? number_format($position->salary_max, 2) : __('N/A') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('positions.show', $position) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('positions.edit', $position) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __("Delete Position") }}',
                                        '{{ __("Are you sure you want to delete :name?", ["name" => $position->name]) }}',
                                        function() { document.getElementById('delete-form-{{ $position->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $position->id }}" action="{{ route('positions.destroy', $position) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('No positions found.') }}</td>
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
        $('#positionsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
