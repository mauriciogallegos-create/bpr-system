@extends('layouts.app')

@section('title', __('Evaluation Report'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Evaluation Report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Evaluations') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="evaluationsReportTable">
                <thead>
                    <tr>
                        <th>{{ __('Employee') }}</th>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Evaluator') }}</th>
                        <th>{{ __('Score') }}</th>
                        <th>{{ __('Rating') }}</th>
                        <th>{{ __('Period') }}</th>
                        <th>{{ __('Date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evaluations ?? [] as $evaluation)
                    <tr>
                        <td>{{ $evaluation->employee?->first_name }} {{ $evaluation->employee?->last_name ?? __('N/A') }}</td>
                        <td>{{ $evaluation->employee?->department?->name ?? __('N/A') }}</td>
                        <td>{{ $evaluation->evaluator?->name ?? __('N/A') }}</td>
                        <td><strong>{{ number_format($evaluation->score, 2) }}</strong></td>
                        <td>
                            @php
                                $score = (float) $evaluation->score;
                                if ($score >= 4.5) $rating = ['label' => __('Excellent'), 'class' => 'success'];
                                elseif ($score >= 3.5) $rating = ['label' => __('Good'), 'class' => 'info'];
                                elseif ($score >= 2.5) $rating = ['label' => __('Average'), 'class' => 'warning'];
                                else $rating = ['label' => __('Needs Improvement'), 'class' => 'danger'];
                            @endphp
                            <span class="badge bg-{{ $rating['class'] }}">{{ $rating['label'] }}</span>
                        </td>
                        <td>{{ $evaluation->period ?? __('N/A') }}</td>
                        <td>{{ $evaluation->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">{{ __('No evaluations found.') }}</td>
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
        $('#evaluationsReportTable').DataTable({
            responsive: true,
            order: [[6, 'desc']],
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-success' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-danger' },
                { extend: 'print', className: 'btn btn-sm btn-outline-info' }
            ]
        });
    });
</script>
@endpush
