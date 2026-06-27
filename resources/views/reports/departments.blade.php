@extends('layouts.app')

@section('title', __('Department Report'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Department Report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Departments') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    @php
        $stats = $departments ?? collect();
        $totalDepts = $stats->count();
        $totalEmployees = $stats->sum(fn($d) => $d->employees_count ?? $d->employees->count());
        $avgEmployees = $totalDepts > 0 ? round($totalEmployees / $totalDepts, 1) : 0;
    @endphp
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card border-left-primary">
            <div class="card-body">
                <div class="kpi-label">{{ __('Total Departments') }}</div>
                <div class="kpi-value">{{ $totalDepts }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card border-left-success">
            <div class="card-body">
                <div class="kpi-label">{{ __('Total Employees') }}</div>
                <div class="kpi-value">{{ $totalEmployees }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card kpi-card border-left-info">
            <div class="card-body">
                <div class="kpi-label">{{ __('Avg Employees/Dept') }}</div>
                <div class="kpi-value">{{ $avgEmployees }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="departmentsReportTable">
                <thead>
                    <tr>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Employees') }}</th>
                        <th>{{ __('Avg Salary') }}</th>
                        <th>{{ __('Head') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments ?? [] as $dept)
                    <tr>
                        <td>{{ $dept->name }}</td>
                        <td>{{ $dept->code ?? __('N/A') }}</td>
                        <td>{{ $dept->employees_count ?? $dept->employees->count() }}</td>
                        <td>
                            @php $avgSal = $dept->employees_avg_salary ?? ($dept->employees->avg('salary') ?? 0); @endphp
                            {{ $avgSal ? number_format($avgSal, 2) : __('N/A') }}
                        </td>
                        <td>{{ $dept->head?->first_name ?? ($dept->head_name ?? __('N/A')) }}</td>
                        <td>
                            @php $isActive = $dept->is_active ?? $dept->active ?? true; @endphp
                            <span class="badge bg-{{ $isActive ? 'success' : 'secondary' }}">{{ $isActive ? __('Active') : __('Inactive') }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">{{ __('No departments found.') }}</td>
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
        $('#departmentsReportTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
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
