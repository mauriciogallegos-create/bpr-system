@extends('layouts.app')

@section('title', __('Departments'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Departments') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Departments') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('departments.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Department') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="departmentsTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                    <tr>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->code }}</td>
                        <td>{{ Str::limit($department->description, 50) }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __("Delete Department") }}',
                                        '{{ __("Are you sure you want to delete :name?", ["name" => $department->name]) }}',
                                        function() { document.getElementById('delete-form-{{ $department->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $department->id }}" action="{{ route('departments.destroy', $department) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">{{ __('No departments found.') }}</td>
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
        $('#departmentsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
