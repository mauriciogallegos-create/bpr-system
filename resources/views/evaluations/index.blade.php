@extends('layouts.app')

@section('title', __('Evaluations'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Evaluations') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Evaluations') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('evaluations.create') }}" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> {{ __('New Evaluation') }}
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="evaluationsTable">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Evaluator') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Period') }}</th>
                        <th>{{ __('Overall Score') }}</th>
                        <th>{{ __('Rating') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evaluations as $evaluation)
                    <tr>
                        <td>{{ $evaluation->code }}</td>
                        <td>{{ $evaluation->employee?->first_name }} {{ $evaluation->employee?->last_name }}</td>
                        <td>{{ $evaluation->evaluator?->first_name }} {{ $evaluation->evaluator?->last_name }}</td>
                        <td>{{ $evaluation->evaluation_date ? $evaluation->evaluation_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $evaluation->period }}</td>
                        <td>{{ $evaluation->overall_score ?? __('N/A') }}</td>
                        <td>
                            @php
                                $ratingClasses = ['excellent' => 'success', 'good' => 'info', 'average' => 'warning', 'below_average' => 'warning', 'poor' => 'danger'];
                                $ratingClass = $ratingClasses[$evaluation->rating] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $ratingClass }}">{{ $evaluation->rating ? __(ucfirst(str_replace('_', ' ', $evaluation->rating))) : __('N/A') }}</span>
                        </td>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                $statusClass = $statusClasses[$evaluation->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($evaluation->status)) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('evaluations.show', $evaluation) }}" class="btn btn-sm btn-outline-info" title="{{ __('View') }}">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('evaluations.edit', $evaluation) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"
                                    onclick="confirmDialog(
                                        '{{ __('Delete Evaluation') }}',
                                        '{{ __('Are you sure you want to delete evaluation :code?', ['code' => $evaluation->code]) }}',
                                        function() { document.getElementById('delete-form-{{ $evaluation->id }}').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $evaluation->id }}" action="{{ route('evaluations.destroy', $evaluation) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">{{ __('No evaluations found.') }}</td>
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
        $('#evaluationsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
@endpush
