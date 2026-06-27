@extends('layouts.app')

@section('title', __('Evaluation Criteria'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Evaluation Criteria') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Evaluation Criteria') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('evaluation-criteria.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Criterion') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="criteriaTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Max Score') }}</th>
                        <th>{{ __('Weight') }}</th>
                        <th>{{ __('Active') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($criteria as $criterion)
                    <tr>
                        <td>{{ $criterion->name }}</td>
                        <td>{{ $criterion->code }}</td>
                        <td>{{ $criterion->max_score }}</td>
                        <td>{{ $criterion->weight }}</td>
                        <td>
                            <span class="badge bg-{{ $criterion->is_active ? 'success' : 'secondary' }}">
                                {{ $criterion->is_active ? __('Yes') : __('No') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('evaluation-criteria.show', $criterion) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('evaluation-criteria.edit', $criterion) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Criterion') }}',
                                        '{{ __('Are you sure you want to delete :name?', ['name' => $criterion->name]) }}',
                                        function() { document.getElementById('delete-form-{{ $criterion->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $criterion->id }}" action="{{ route('evaluation-criteria.destroy', $criterion) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">{{ __('No criteria found.') }}</td>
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
        $('#criteriaTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
