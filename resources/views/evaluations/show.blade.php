@extends('layouts.app')

@section('title', __('Evaluation - :code', ['code' => $evaluation->code]))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Evaluation :code', ['code' => $evaluation->code]) }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('evaluations.index') }}">{{ __('Evaluations') }}</a></li>
                    <li class="breadcrumb-item active">{{ $evaluation->code }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Evaluation Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Code') }}</th>
                        <td>{{ $evaluation->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <td>{{ $evaluation->employee?->first_name }} {{ $evaluation->employee?->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Evaluator') }}</th>
                        <td>{{ $evaluation->evaluator?->first_name }} {{ $evaluation->evaluator?->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <td>{{ $evaluation->evaluation_date ? $evaluation->evaluation_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Period') }}</th>
                        <td>{{ $evaluation->period }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $statusClasses = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                $statusClass = $statusClasses[$evaluation->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ __(ucfirst($evaluation->status)) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Score Summary') }}</div>
            <div class="card-body text-center">
                <h2 class="display-4 fw-bold text-bpr-primary">{{ $evaluation->overall_score ?? __('N/A') }}</h2>
                <p class="text-muted mb-2">{{ __('Overall Score') }}</p>
                @if($evaluation->rating)
                    @php
                        $ratingClasses = ['excellent' => 'success', 'good' => 'info', 'average' => 'warning', 'below_average' => 'warning', 'poor' => 'danger'];
                        $ratingClass = $ratingClasses[$evaluation->rating] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $ratingClass }} fs-6">{{ __(ucfirst(str_replace('_', ' ', $evaluation->rating))) }}</span>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">{{ __('Comments') }}</div>
            <div class="card-body">
                <p>{{ $evaluation->comments ?? __('No comments provided.') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">{{ __('Criteria Scores') }}</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Criterion') }}</th>
                        <th>{{ __('Max Score') }}</th>
                        <th>{{ __('Score') }}</th>
                        <th>{{ __('Comment') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evaluation->details as $detail)
                    <tr>
                        <td>{{ $detail->criterion?->name ?? __('N/A') }}</td>
                        <td>{{ $detail->criterion?->max_score ?? __('N/A') }}</td>
                        <td>{{ $detail->score }}</td>
                        <td>{{ $detail->comment ?? __('N/A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">{{ __('No scores recorded.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('evaluations.edit', $evaluation) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Evaluation') }}',
            '{{ __('Are you sure you want to delete evaluation :code?', ['code' => $evaluation->code]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('evaluations.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('evaluations.destroy', $evaluation) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
